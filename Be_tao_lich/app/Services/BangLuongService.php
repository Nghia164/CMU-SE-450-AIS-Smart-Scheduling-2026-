<?php

namespace App\Services;

use App\Models\BangLuong;
use App\Models\CaMau;
use App\Models\CaTrong;
use App\Models\ChamCong;
use App\Models\DangKyCaTrong;
use App\Models\NhanVien;
use App\Models\PhanCongCa;
use App\Models\RangBuoc;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BangLuongService
{
    private const VALID_SHIFT_STATUS = ['ASSIGNED', 'CONFIRMED'];

    /**
     * Lấy cấu hình ngày lễ từ GENERAL_SETTINGS trong bảng rang_buoc
     */
    public function getHolidaySettings(): array
    {
        $settingRec = RangBuoc::where('ma_rang_buoc', 'GENERAL_SETTINGS')->first();
        $default = [
            'holidayMultiplier' => 1.5,
            'holidays' => [
                ['id' => 'h1', 'date' => '2026-01-01', 'name' => 'Tết Dương Lịch', 'multiplier' => 1.5],
                ['id' => 'h2', 'date' => '2026-04-30', 'name' => 'Ngày Giải phóng miền Nam', 'multiplier' => 1.5],
                ['id' => 'h3', 'date' => '2026-05-01', 'name' => 'Ngày Quốc tế Lao động', 'multiplier' => 1.5],
                ['id' => 'h4', 'date' => '2026-09-02', 'name' => 'Quốc khánh', 'multiplier' => 1.5],
            ],
        ];

        if ($settingRec && !empty($settingRec->gia_tri)) {
            $val = is_array($settingRec->gia_tri) ? $settingRec->gia_tri : json_decode($settingRec->gia_tri, true);
            if (is_array($val)) {
                return array_merge($default, $val);
            }
        }
        return $default;
    }

    /**
     * Xác định periodKey chuẩn hóa cho kỳ tính lương
     */
    public function resolvePeriodKey(string $from, string $to, ?string $periodType = null, ?string $monthKey = null): string
    {
        if ($monthKey) {
            return $monthKey;
        }
        if ($periodType === 'month') {
            return substr($from, 0, 7);
        }
        // Nếu là nguyên 1 tháng dương lịch
        $start = Carbon::parse($from);
        $end = Carbon::parse($to);
        if ($start->day === 1 && $end->isSameDay($start->copy()->endOfMonth())) {
            return $start->format('Y-m');
        }
        return "{$from}_{$to}";
    }

    /**
     * Tính toán tổng hợp bảng lương theo kỳ
     */
    public function tinhLuongKy(string $from, string $to, ?string $periodKey = null): array
    {
        $from = Carbon::parse($from)->format('Y-m-d');
        $to = Carbon::parse($to)->format('Y-m-d');
        $resolvedKey = $periodKey ?: $this->resolvePeriodKey($from, $to);

        // 1. KIỂM TRA XEM KỲ NÀY ĐÃ ĐƯỢC CHỐT (LOCKED) TRONG BẢNG BANG_LUONGS CHƯA
        $lockedRecords = BangLuong::with(['nhanVien.roleTag', 'nguoiChot'])
            ->where(function ($q) use ($resolvedKey, $from, $to) {
                $q->where('ky_luong', $resolvedKey)
                  ->orWhere(function ($sub) use ($from, $to) {
                      $sub->where('tu_ngay', $from)->where('den_ngay', $to);
                  });
            })
            ->where('trang_thai', 'LOCKED')
            ->get();

        if ($lockedRecords->isNotEmpty()) {
            // ĐỌC TRỰC TIẾP TỪ SNAPSHOT ĐÃ LƯU
            return $this->formatLockedSnapshot($lockedRecords, $from, $to, $resolvedKey);
        }

        // 2. KỲ CHƯA CHỐT: TÍNH TOÁN DỮ LIỆU THỰC TẾ (REAL-TIME ENGINE)
        return $this->calculateLivePayroll($from, $to, $resolvedKey);
    }

    /**
     * Định dạng kết quả từ snapshot đã chốt (Bất biến)
     */
    private function formatLockedSnapshot($lockedRecords, string $from, string $to, string $periodKey): array
    {
        $first = $lockedRecords->first();
        $thoiGianChot = $first->thoi_gian_chot ? $first->thoi_gian_chot->format('d/m/Y H:i:s') : null;
        $nguoiChot = $first->nguoiChot?->email ?? ('Quản lý #' . ($first->nguoi_chot_id ?? 1));

        $rows = [];
        $totals = [
            'employeeCount' => $lockedRecords->count(),
            'actualHours'   => 0.0,
            'holidayHours'  => 0.0,
            'basePay'       => 0,
            'holidayPay'    => 0,
            'openShiftBonus'=> 0,
            'total'         => 0,
            'payrollCost'   => 0,
            'shiftCount'    => 0,
        ];

        foreach ($lockedRecords as $bl) {
            $nv = $bl->nhanVien;
            $contractStr = strtoupper((string)($nv?->loai_hop_dong ?? 'PART_TIME')) === 'FULL_TIME' ? 'Full-time' : 'Part-time';
            $roleStr = $nv?->roleTag?->ten_role ?? 'Nhân viên';

            $rowActual = (float)$bl->tong_gio_lam;
            $rowHolidayHours = (float)$bl->gio_le;
            $rowWage = (float)$bl->muc_luong_gio;
            $rowBase = (int)($bl->luong_thuong ?: round($rowActual * $rowWage));
            $rowHolidayPay = (int)$bl->tien_le;
            $rowBonus = (int)$bl->thuong_ca_mo;
            $rowTotal = (int)$bl->tong_tien;

            $totals['actualHours'] += $rowActual;
            $totals['holidayHours'] += $rowHolidayHours;
            $totals['basePay'] += $rowBase;
            $totals['holidayPay'] += $rowHolidayPay;
            $totals['openShiftBonus'] += $rowBonus;
            $totals['total'] += $rowTotal;
            $totals['payrollCost'] += $rowTotal;

            $rows[] = [
                'id'              => $nv?->nhan_vien_id ?? $bl->nhan_vien_id,
                'employeeId'      => 'NV' . str_pad($nv?->nhan_vien_id ?? $bl->nhan_vien_id, 3, '0', STR_PAD_LEFT),
                'nhanVienId'      => $nv?->nhan_vien_id ?? $bl->nhan_vien_id,
                'name'            => $nv?->ho_ten ?? ('Nhân viên #' . $bl->nhan_vien_id),
                'avatar'          => $nv?->hinh_anh,
                'roleTag'         => $roleStr,
                'contract'        => $contractStr,
                'hourlyWage'      => $rowWage,
                'actualHours'     => round($rowActual, 2),
                'holidayHours'    => round($rowHolidayHours, 2),
                'basePay'         => $rowBase,
                'holidayPay'      => $rowHolidayPay,
                'openShiftBonus'  => $rowBonus,
                'total'           => $rowTotal,
                'netSalary'       => $rowTotal,
                'isLocked'        => true,
                'status'          => 'LOCKED',
                'snapshotDetails' => $bl->snapshot_data,
            ];
        }

        $totals['actualHours'] = round($totals['actualHours'], 2);
        $totals['holidayHours'] = round($totals['holidayHours'], 2);

        return [
            'status'      => true,
            'isLocked'    => true,
            'periodKey'   => $periodKey,
            'periodLabel' => $this->formatPeriodLabel($from, $to, $periodKey),
            'from'        => $from,
            'to'          => $to,
            'lockedAt'    => $thoiGianChot,
            'lockedBy'    => $nguoiChot,
            'rows'        => $rows,
            'totals'      => $totals,
            'issues'      => [
                'missingCheckout' => 0,
                'missingShifts'   => [],
            ],
        ];
    }

    /**
     * Tính toán trực tiếp dữ liệu lương từ DB
     */
    private function calculateLivePayroll(string $from, string $to, string $periodKey): array
    {
        $holidayCfg = $this->getHolidaySettings();
        $holidays = collect($holidayCfg['holidays'] ?? [])->keyBy('date');
        $defaultHolidayMultiplier = (float)($holidayCfg['holidayMultiplier'] ?? 1.5);

        // 1. Lấy danh sách nhân viên đang hoạt động
        $employees = NhanVien::with('roleTag')
            ->where('trang_thai', '!=', 'RESIGNED')
            ->orderBy('nhan_vien_id', 'asc')
            ->get();

        // 2. Lấy toàn bộ phân công ca trong kỳ
        $shifts = PhanCongCa::with('caMau')
            ->whereBetween('ngay_lam', [$from, $to])
            ->whereIn('trang_thai', self::VALID_SHIFT_STATUS)
            ->get();

        // 3. Lấy toàn bộ bản ghi chấm công tương ứng
        $shiftIds = $shifts->pluck('phan_cong_ca_id')->filter()->all();
        $attendances = ChamCong::whereIn('phan_cong_ca_id', $shiftIds)
            ->orderBy('cham_cong_id')
            ->get()
            ->keyBy('phan_cong_ca_id');

        // 4. Lấy toàn bộ thưởng ca trực mở hợp lệ trong kỳ
        // Điều kiện: dang_ky_ca_trongs.trang_thai = 'APPROVED', ca_trongs.tien_thuong > 0, ca_trongs.ngay_lam trong kỳ
        $openShiftClaims = DangKyCaTrong::join('ca_trongs', 'dang_ky_ca_trongs.ca_trong_id', '=', 'ca_trongs.ca_trong_id')
            ->where('dang_ky_ca_trongs.trang_thai', 'APPROVED')
            ->whereBetween('ca_trongs.ngay_lam', [$from, $to])
            ->where('ca_trongs.tien_thuong', '>', 0)
            ->select('dang_ky_ca_trongs.nhan_vien_id', 'ca_trongs.ca_trong_id', 'ca_trongs.tien_thuong', 'ca_trongs.ngay_lam')
            ->get()
            ->unique(fn($item) => $item->nhan_vien_id . '_' . $item->ca_trong_id);

        $bonusByEmp = $openShiftClaims->groupBy('nhan_vien_id')->map(function ($claims) {
            return (float)$claims->sum('tien_thuong');
        });

        $now = Carbon::now();
        $rows = [];
        $missingCheckoutShifts = [];

        $totals = [
            'employeeCount' => 0,
            'actualHours'   => 0.0,
            'holidayHours'  => 0.0,
            'basePay'       => 0,
            'holidayPay'    => 0,
            'openShiftBonus'=> 0,
            'total'         => 0,
            'payrollCost'   => 0,
            'shiftCount'    => 0,
        ];

        // Nhóm ca theo nhân viên
        $shiftsByEmp = $shifts->groupBy('nhan_vien_id');

        foreach ($employees as $emp) {
            $empShifts = $shiftsByEmp->get($emp->nhan_vien_id, collect());
            $hourlyWage = (float)($emp->muc_luong_gio ?? 0);
            $contractStr = strtoupper((string)$emp->loai_hop_dong) === 'FULL_TIME' ? 'Full-time' : 'Part-time';
            $roleStr = $emp->roleTag?->ten_role ?? 'Nhân viên';

            $actualHours = 0.0;
            $holidayHours = 0.0;
            $holidayPay = 0;
            $empShiftCount = 0;
            $shiftDetails = [];

            foreach ($empShifts as $pc) {
                $cm = $pc->caMau;
                if (!$cm) continue;

                $empShiftCount++;
                $cc = $attendances->get($pc->phan_cong_ca_id);
                $ngayLamStr = Carbon::parse($pc->ngay_lam)->format('Y-m-d');

                // Kiểm tra ngày lễ
                $isHoliday = $holidays->has($ngayLamStr);
                $holidayObj = $isHoliday ? $holidays->get($ngayLamStr) : null;
                $holidayMultiplier = $isHoliday
                    ? (float)($holidayObj['multiplier'] ?? $defaultHolidayMultiplier)
                    : 1.0;
                // Phụ trội ngày lễ (tránh tính trùng với 100% lương thường)
                $extraHolidayRate = max(0.0, $holidayMultiplier - 1.0);

                // Giờ thực tế từ chấm công
                $vao = $cc && $cc->gio_vao ? Carbon::parse($cc->gio_vao) : null;
                $ra = $cc && $cc->gio_ra ? Carbon::parse($cc->gio_ra) : null;

                $caActual = 0.0;
                $shiftStatus = 'On-Time';

                if ($vao && $ra && $ra->gt($vao)) {
                    $caActual = round($vao->diffInMinutes($ra) / 60, 2);
                    $shiftStatus = 'COMPLETED';
                } elseif ($vao && !$ra) {
                    $shiftStatus = 'Missing-Checkout';
                    $missingCheckoutShifts[] = [
                        'id' => $pc->phan_cong_ca_id,
                        'employeeId' => 'NV' . str_pad($emp->nhan_vien_id, 3, '0', STR_PAD_LEFT),
                        'employeeName' => $emp->ho_ten,
                        'date' => $ngayLamStr,
                        'shiftName' => $cm->ten_ca,
                    ];
                } elseif (!$vao) {
                    $shiftStatus = 'Absent';
                }

                $actualHours += $caActual;

                // Tính tiền ngày lễ cho ca này (nếu ca diễn ra vào ngày lễ và có chấm công)
                $caHolidayPay = 0;
                if ($isHoliday && $caActual > 0) {
                    $holidayHours += $caActual;
                    $caHolidayPay = (int)round($caActual * $hourlyWage * $extraHolidayRate);
                    $holidayPay += $caHolidayPay;
                }

                $caBasePay = (int)round($caActual * $hourlyWage);
                $caTotalPay = $caBasePay + $caHolidayPay;

                $shiftDetails[] = [
                    'id'               => $pc->phan_cong_ca_id,
                    'date'             => Carbon::parse($pc->ngay_lam)->format('d/m/Y'),
                    'iso'              => $ngayLamStr,
                    'shiftName'        => $cm->ten_ca,
                    'scheduled'        => substr($cm->gio_bat_dau, 0, 5) . ' - ' . substr($cm->gio_ket_thuc, 0, 5),
                    'checkIn'          => $vao ? $vao->format('H:i') : '--:--',
                    'checkOut'         => $ra ? $ra->format('H:i') : '--:--',
                    'actualHours'      => $caActual,
                    'isHoliday'        => $isHoliday,
                    'holidayName'      => $holidayObj['name'] ?? null,
                    'holidayMultiplier'=> $holidayMultiplier,
                    'hourlyWage'       => $hourlyWage,
                    'basePay'          => $caBasePay,
                    'holidayPay'       => $caHolidayPay,
                    'totalPay'         => $caTotalPay,
                    'status'           => $shiftStatus,
                ];
            }

            // Thưởng ca trực mở
            $bonus = (int)($bonusByEmp->get($emp->nhan_vien_id, 0));

            // Lương thường = Giờ thực tế * Lương giờ hợp đồng
            $basePay = (int)round($actualHours * $hourlyWage);

            // Tổng lương = Lương thường + Tiền ngày lễ + Thưởng ca trực mở
            $totalSalary = $basePay + $holidayPay + $bonus;

            // Chỉ thêm vào bảng lương nếu có giờ làm hoặc có phân công ca hoặc có thưởng
            if ($empShiftCount > 0 || $actualHours > 0 || $bonus > 0) {
                $totals['employeeCount']++;
                $totals['actualHours'] += $actualHours;
                $totals['holidayHours'] += $holidayHours;
                $totals['basePay'] += $basePay;
                $totals['holidayPay'] += $holidayPay;
                $totals['openShiftBonus'] += $bonus;
                $totals['total'] += $totalSalary;
                $totals['payrollCost'] += $totalSalary;
                $totals['shiftCount'] += $empShiftCount;

                $rows[] = [
                    'id'              => $emp->nhan_vien_id,
                    'employeeId'      => 'NV' . str_pad($emp->nhan_vien_id, 3, '0', STR_PAD_LEFT),
                    'nhanVienId'      => $emp->nhan_vien_id,
                    'name'            => $emp->ho_ten,
                    'avatar'          => $emp->hinh_anh,
                    'roleTag'         => $roleStr,
                    'contract'        => $contractStr,
                    'hourlyWage'      => $hourlyWage,
                    'actualHours'     => round($actualHours, 2),
                    'holidayHours'    => round($holidayHours, 2),
                    'basePay'         => $basePay,
                    'holidayPay'      => $holidayPay,
                    'openShiftBonus'  => $bonus,
                    'total'           => $totalSalary,
                    'netSalary'       => $totalSalary,
                    'shiftCount'      => $empShiftCount,
                    'isLocked'        => false,
                    'status'          => 'CHUA_CHOT',
                    'shifts'          => $shiftDetails,
                ];
            }
        }

        $totals['actualHours'] = round($totals['actualHours'], 2);
        $totals['holidayHours'] = round($totals['holidayHours'], 2);

        return [
            'status'      => true,
            'isLocked'    => false,
            'periodKey'   => $periodKey,
            'periodLabel' => $this->formatPeriodLabel($from, $to, $periodKey),
            'from'        => $from,
            'to'          => $to,
            'lockedAt'    => null,
            'lockedBy'    => null,
            'rows'        => $rows,
            'totals'      => $totals,
            'issues'      => [
                'missingCheckout' => count($missingCheckoutShifts),
                'missingShifts'   => $missingCheckoutShifts,
            ],
        ];
    }

    /**
     * Chốt kỳ lương (Manager): Kiểm tra điều kiện nghiêm ngặt và lưu snapshot bất biến
     */
    /** Ngày (Y-m-d) có thuộc kỳ lương đã chốt không */
    public static function ngayThuocKyDaChot($ngay): bool
    {
        $d = Carbon::parse($ngay)->format('Y-m-d');
        return BangLuong::where('trang_thai', 'LOCKED')->where('tu_ngay', '<=', $d)->where('den_ngay', '>=', $d)->exists();
    }

    /** Mở chốt kỳ lương: xóa snapshot đã chốt để bảng lương được tính lại */
    public function moChotKyLuong(string $from, string $to, ?string $periodKey = null): array
    {
        $from = Carbon::parse($from)->format('Y-m-d');
        $to = Carbon::parse($to)->format('Y-m-d');
        $key = $periodKey ?: $this->resolvePeriodKey($from, $to);
        $q = BangLuong::where('trang_thai', 'LOCKED')->where(function ($w) use ($key, $from, $to) {
            $w->where('ky_luong', $key)->orWhere(function ($s) use ($from, $to) {
                $s->where('tu_ngay', $from)->where('den_ngay', $to);
            });
        });
        if (!$q->exists()) {
            return ['status' => false, 'message' => "Kỳ lương [{$key}] chưa được chốt."];
        }
        $q->delete();
        return ['status' => true, 'message' => "Đã mở chốt kỳ lương [{$key}]. Bảng lương sẽ được tính lại."];
    }

    public function chotKyLuong(string $from, string $to, int $managerTaiKhoanId, ?string $periodKey = null): array
    {
        $from = Carbon::parse($from)->format('Y-m-d');
        $to = Carbon::parse($to)->format('Y-m-d');
        $resolvedKey = $periodKey ?: $this->resolvePeriodKey($from, $to);

        // 0. Chỉ được chốt khi kỳ lương đã kết thúc
        if (Carbon::parse($to)->gte(Carbon::today())) {
            return [
                'status'  => false,
                'message' => 'Kỳ lương chưa kết thúc (ngày hiện tại chưa qua ngày cuối kỳ), không thể chốt sổ.',
            ];
        }

        // 1. Kiểm tra chống chốt trùng / chồng lấn kỳ đã chốt
        $alreadyLocked = BangLuong::where('trang_thai', 'LOCKED')
            ->where(function ($q) use ($resolvedKey, $from, $to) {
                $q->where('ky_luong', $resolvedKey)
                  ->orWhere(function ($sub) use ($from, $to) {
                      $sub->where('tu_ngay', '<=', $to)->where('den_ngay', '>=', $from);
                  });
            })->exists();

        if ($alreadyLocked) {
            return [
                'status'  => false,
                'message' => "Kỳ lương [{$resolvedKey}] đã được chốt hoặc chồng lấn với kỳ đã chốt. Không thể thực hiện chốt lại.",
            ];
        }

        // 2. Tính toán dữ liệu thực tế và đối soát trước khi chốt
        $payroll = $this->calculateLivePayroll($from, $to, $resolvedKey);

        // Kiểm tra 1: Không có ca thiếu giờ vào/ra
        if (!empty($payroll['issues']['missingCheckout']) && $payroll['issues']['missingCheckout'] > 0) {
            return [
                'status'  => false,
                'message' => "Không thể chốt kỳ lương: Còn {$payroll['issues']['missingCheckout']} ca làm việc thiếu giờ ra (Missing-Checkout) chưa được đối soát.",
                'issues'  => $payroll['issues'],
            ];
        }

        // Kiểm tra 2: Lương hợp đồng hợp lệ
        foreach ($payroll['rows'] as $r) {
            if ($r['actualHours'] > 0 && ($r['hourlyWage'] <= 0 || empty($r['hourlyWage']))) {
                return [
                    'status'  => false,
                    'message' => "Không thể chốt kỳ lương: Nhân viên {$r['name']} ({$r['employeeId']}) chưa được thiết lập mức lương hợp đồng hợp lệ.",
                ];
            }
        }

        // Kiểm tra 3: Có phát sinh dữ liệu
        if (empty($payroll['rows'])) {
            return [
                'status'  => false,
                'message' => "Không có dữ liệu công hoặc lương nào phát sinh trong kỳ [{$resolvedKey}] để chốt.",
            ];
        }

        // 3. THỰC HIỆN GIAO DỊCH DATABASE TRANSACTION ĐỂ LƯU SNAPSHOT
        DB::beginTransaction();
        try {
            $now = Carbon::now();

            foreach ($payroll['rows'] as $r) {
                BangLuong::create([
                    'nhan_vien_id'   => $r['nhanVienId'],
                    'tu_ngay'        => $from,
                    'den_ngay'       => $to,
                    'tong_gio_lam'   => $r['actualHours'],
                    'muc_luong_gio'  => $r['hourlyWage'],
                    'luong_thuong'   => $r['basePay'],
                    'gio_le'         => $r['holidayHours'],
                    'tien_le'        => $r['holidayPay'],
                    'thuong_ca_mo'   => $r['openShiftBonus'],
                    'tong_tien'      => $r['total'],
                    'trang_thai'     => 'LOCKED',
                    'nguoi_chot_id'  => $managerTaiKhoanId,
                    'thoi_gian_chot' => $now,
                    'ky_luong'       => $resolvedKey,
                    'snapshot_data'  => [
                        'row'       => $r,
                        'shifts'    => $r['shifts'] ?? [],
                        'locked_at' => $now->toDateTimeString(),
                        'locked_by' => $managerTaiKhoanId,
                    ],
                ]);
            }

            DB::commit();

            // Báo cho nhân viên trong kỳ lương (lỗi gửi không ảnh hưởng việc chốt)
            ThongBaoService::guiChoNhanVien(
                collect($payroll['rows'])->pluck('nhanVienId')->unique()->all(),
                'Kỳ lương đã được chốt',
                'Kỳ lương ' . Carbon::parse($from)->format('d/m/Y') . ' - ' . Carbon::parse($to)->format('d/m/Y') . ' đã được quản lý chốt sổ.',
                'payroll',
                '/employees/attendance'
            );

            return [
                'status'      => true,
                'message'     => "Đã chốt sổ kỳ lương [{$resolvedKey}] thành công cho {$payroll['totals']['employeeCount']} nhân viên.",
                'periodKey'   => $resolvedKey,
                'lockedAt'    => $now->format('d/m/Y H:i:s'),
                'totalAmount' => $payroll['totals']['total'],
            ];
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("Lỗi khi chốt kỳ lương: " . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return [
                'status'  => false,
                'message' => "Lỗi hệ thống khi lưu snapshot chốt kỳ lương: " . $e->getMessage(),
            ];
        }
    }

    /**
     * Chi tiết phiếu lương cho 1 nhân viên
     */
    public function getEmployeePayslip(int $nhanVienId, string $from, string $to, ?string $periodKey = null): array
    {
        $payroll = $this->tinhLuongKy($from, $to, $periodKey);
        $empRow = collect($payroll['rows'])->firstWhere('nhanVienId', $nhanVienId);

        if (!$empRow) {
            $nv = NhanVien::with('roleTag')->find($nhanVienId);
            if (!$nv) {
                throw new \Exception("Không tìm thấy thông tin nhân viên #{$nhanVienId}.");
            }
            $contractStr = strtoupper((string)$nv->loai_hop_dong) === 'FULL_TIME' ? 'Full-time' : 'Part-time';
            $empRow = [
                'id'             => $nv->nhan_vien_id,
                'employeeId'     => 'NV' . str_pad($nv->nhan_vien_id, 3, '0', STR_PAD_LEFT),
                'nhanVienId'     => $nv->nhan_vien_id,
                'name'           => $nv->ho_ten,
                'roleTag'        => $nv->roleTag?->ten_role ?? 'Nhân viên',
                'contract'       => $contractStr,
                'hourlyWage'     => (float)$nv->muc_luong_gio,
                'actualHours'    => 0,
                'holidayHours'   => 0,
                'basePay'        => 0,
                'holidayPay'     => 0,
                'openShiftBonus' => 0,
                'total'          => 0,
                'shifts'         => [],
            ];
        }

        $shifts = $empRow['shifts'] ?? ($empRow['snapshotDetails']['shifts'] ?? []);

        return [
            'status'         => true,
            'employee'       => [
                'id'         => $empRow['employeeId'],
                'name'       => $empRow['name'],
                'roleTag'    => $empRow['roleTag'],
                'contract'   => $empRow['contract'],
                'hourlyWage' => $empRow['hourlyWage'],
            ],
            'periodLabel'    => $payroll['periodLabel'],
            'from'           => $from,
            'to'             => $to,
            'shifts'         => $shifts,
            'totalHours'     => $empRow['actualHours'],
            'holidayHours'   => $empRow['holidayHours'],
            'basePay'        => $empRow['basePay'],
            'holidayPay'     => $empRow['holidayPay'],
            'openShiftBonus' => $empRow['openShiftBonus'],
            'totalSalary'    => $empRow['basePay'] + $empRow['holidayPay'],
            'netPay'         => $empRow['total'],
            'isLocked'       => $payroll['isLocked'],
        ];
    }

    private function formatPeriodLabel(string $from, string $to, string $periodKey): string
    {
        $dFrom = Carbon::parse($from);
        $dTo = Carbon::parse($to);
        if ($dFrom->day === 1 && $dTo->isSameDay($dFrom->copy()->endOfMonth())) {
            return "Tháng " . $dFrom->format('m/Y');
        }
        return "Từ " . $dFrom->format('d/m/Y') . " đến " . $dTo->format('d/m/Y');
    }
}
