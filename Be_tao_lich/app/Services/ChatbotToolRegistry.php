<?php

namespace App\Services;

/**
 * ChatbotToolRegistry:
 * Danh bạ định nghĩa toàn bộ công cụ nghiệp vụ của Backend Smart Scheduling
 * Cung cấp Schemas cho Gemini NLU Tool Planner và ánh xạ phương thức thực thi vào ChatbotDataProvider.
 */
class ChatbotToolRegistry
{
    protected ChatbotDataProvider $dataProvider;

    public function __construct(ChatbotDataProvider $dataProvider)
    {
        $this->dataProvider = $dataProvider;
    }

    /**
     * Lấy danh sách Schema các công cụ để gửi cho Gemini NLU Tool Planner
     */
    public function getToolSchemas(): array
    {
        return [
            [
                'name' => 'get_staff_list',
                'description' => 'Lấy danh sách nhân viên vai trò STAFF đang làm việc, vị trí công việc (RoleTag), loại hợp đồng.',
                'parameters' => [
                    'status' => ['type' => 'string', 'enum' => ['ACTIVE', 'INACTIVE'], 'description' => 'Trạng thái nhân viên, mặc định ACTIVE'],
                    'limit'  => ['type' => 'integer', 'description' => 'Số lượng bản ghi tối đa (mặc định 50)']
                ]
            ],
            [
                'name' => 'find_staff_profile',
                'description' => 'Tra cứu hồ sơ công việc chi tiết của 1 nhân viên cụ thể theo tên hoặc mã nhân viên (lịch trực tuần này, số giờ làm thực tế, số ca trễ, đơn nghỉ).',
                'parameters' => [
                    'query'     => ['type' => 'string', 'required' => true, 'description' => 'Tên hoặc mã nhân viên (ví dụ: "Nguyễn Văn A", "NV001", "Bảo Lê")'],
                    'from_date' => ['type' => 'string', 'description' => 'Ngày bắt đầu định dạng YYYY-MM-DD'],
                    'to_date'   => ['type' => 'string', 'description' => 'Ngày kết thúc định dạng YYYY-MM-DD']
                ]
            ],
            [
                'name' => 'get_schedule_by_date',
                'description' => 'Tra cứu lịch làm việc của toàn bộ nhân viên theo một ngày cụ thể (hôm nay, ngày mai, thứ X, ngày d/m/Y) và tùy chọn lọc theo tên ca (Sáng, Chiều, Tối).',
                'parameters' => [
                    'date'       => ['type' => 'string', 'required' => true, 'description' => 'Ngày cần tra cứu định dạng YYYY-MM-DD'],
                    'shift_name' => ['type' => 'string', 'description' => 'Tên ca cần lọc nếu có (ví dụ "Sáng", "Chiều", "Tối")']
                ]
            ],
            [
                'name' => 'get_staff_schedule',
                'description' => 'Lấy danh sách các ca làm việc của 1 nhân viên cụ thể theo khoảng thời gian.',
                'parameters' => [
                    'nhan_vien_id' => ['type' => 'integer', 'required' => true, 'description' => 'ID của nhân viên'],
                    'from_date'    => ['type' => 'string', 'required' => true, 'description' => 'Ngày bắt đầu YYYY-MM-DD'],
                    'to_date'      => ['type' => 'string', 'required' => true, 'description' => 'Ngày kết thúc YYYY-MM-DD']
                ]
            ],
            [
                'name' => 'get_unassigned_staff',
                'description' => 'Lấy danh sách nhân viên vai trò STAFF đang hoạt động nhưng chưa được phân công bất kỳ ca làm việc nào trong tuần.',
                'parameters' => [
                    'week_monday' => ['type' => 'string', 'required' => true, 'description' => 'Ngày Thứ Hai của tuần cần tra cứu định dạng YYYY-MM-DD']
                ]
            ],
            [
                'name' => 'compare_weekly_schedules',
                'description' => 'So sánh lịch làm việc giữa 2 tuần (đối chiếu tổng ca phân công, số nhân sự tham gia, số ca mở/trống).',
                'parameters' => [
                    'week1_monday' => ['type' => 'string', 'required' => true, 'description' => 'Ngày Thứ Hai của tuần thứ nhất (ví dụ tuần này) YYYY-MM-DD'],
                    'week2_monday' => ['type' => 'string', 'required' => true, 'description' => 'Ngày Thứ Hai của tuần thứ hai (ví dụ tuần trước) YYYY-MM-DD']
                ]
            ],
            [
                'name' => 'get_open_shifts',
                'description' => 'Lấy danh sách ca trống / ca mở (Open Shifts) cần bổ sung nhân sự, số lượng cần và đã nhận. Tuyệt đối không chứa tiền thưởng.',
                'parameters' => [
                    'from_date'       => ['type' => 'string', 'required' => true, 'description' => 'Ngày bắt đầu YYYY-MM-DD'],
                    'to_date'         => ['type' => 'string', 'required' => true, 'description' => 'Ngày kết thúc YYYY-MM-DD'],
                    'only_unclaimed'  => ['type' => 'boolean', 'description' => 'Chỉ lấy những ca mở chưa có bất kỳ ai đăng ký nhận ca (da_nhan = 0)']
                ]
            ],
            [
                'name' => 'get_staff_availability',
                'description' => 'Tra cứu danh sách nhân viên đã đăng ký trạng thái khả dụng (rảnh) theo ngày trong tuần (Chủ nhật, Thứ Bảy, Thứ 2..Thứ 6).',
                'parameters' => [
                    'day_of_week' => ['type' => 'integer', 'required' => true, 'description' => 'Thứ trong tuần: 1 hoặc 8 là Chủ nhật, 2 đến 7 là Thứ Hai đến Thứ Bảy'],
                    'week_monday' => ['type' => 'string', 'description' => 'Ngày Thứ Hai của tuần áp dụng YYYY-MM-DD']
                ]
            ],
            [
                'name' => 'get_active_leaves_today',
                'description' => 'Lấy danh sách nhân viên đang trong thời gian nghỉ phép hợp lệ vào ngày chỉ định.',
                'parameters' => [
                    'date' => ['type' => 'string', 'required' => true, 'description' => 'Ngày cần kiểm tra YYYY-MM-DD']
                ]
            ],
            [
                'name' => 'get_leaves_by_range',
                'description' => 'Lấy danh sách đơn xin nghỉ phép của nhân viên trong khoảng thời gian tuần hoặc tháng.',
                'parameters' => [
                    'from_date' => ['type' => 'string', 'required' => true, 'description' => 'Ngày bắt đầu YYYY-MM-DD'],
                    'to_date'   => ['type' => 'string', 'required' => true, 'description' => 'Ngày kết thúc YYYY-MM-DD']
                ]
            ],
            [
                'name' => 'get_pending_leaves',
                'description' => 'Lấy danh sách các đơn xin nghỉ phép đang ở trạng thái Chờ phê duyệt (PENDING/CHO_DUYET) cần Manager xử lý.',
                'parameters' => []
            ],
            [
                'name' => 'get_shift_exchanges',
                'description' => 'Lấy danh sách các yêu cầu đổi ca làm việc giữa các nhân viên.',
                'parameters' => [
                    'status' => ['type' => 'string', 'description' => 'Trạng thái đổi ca: PENDING, APPROVED, REJECTED']
                ]
            ],
            [
                'name' => 'get_today_attendance_summary',
                'description' => 'Thống kê tổng hợp số liệu chấm công: tổng lượt chấm công, số ca đúng giờ, số ca đi trễ, số ca thiếu giờ ra check-out.',
                'parameters' => [
                    'date' => ['type' => 'string', 'required' => true, 'description' => 'Ngày chấm công YYYY-MM-DD']
                ]
            ],
            [
                'name' => 'get_late_attendance_list',
                'description' => 'Lấy danh sách chi tiết các ca làm việc bị đi trễ hoặc thiếu giờ ra, bao gồm giờ quy định, giờ vào thực tế và số phút trễ.',
                'parameters' => [
                    'from_date' => ['type' => 'string', 'required' => true, 'description' => 'Ngày bắt đầu YYYY-MM-DD'],
                    'to_date'   => ['type' => 'string', 'required' => true, 'description' => 'Ngày kết thúc YYYY-MM-DD']
                ]
            ],
            [
                'name' => 'get_work_hours_summary',
                'description' => 'Thống kê tổng hợp số ca chấm công và tổng giờ làm việc thực tế của tất cả nhân viên Staff (tính từ thời gian check-in/check-out). Tuyệt đối không chứa thông tin tiền lương.',
                'parameters' => [
                    'from_date' => ['type' => 'string', 'required' => true, 'description' => 'Ngày bắt đầu YYYY-MM-DD'],
                    'to_date'   => ['type' => 'string', 'required' => true, 'description' => 'Ngày kết thúc YYYY-MM-DD']
                ]
            ],
            [
                'name' => 'get_top_late_staff',
                'description' => 'Xếp hạng top nhân viên có số lần đi trễ nhiều nhất trong tháng hoặc trong tuần.',
                'parameters' => [
                    'from_date' => ['type' => 'string', 'required' => true, 'description' => 'Ngày bắt đầu YYYY-MM-DD'],
                    'to_date'   => ['type' => 'string', 'required' => true, 'description' => 'Ngày kết thúc YYYY-MM-DD'],
                    'limit'     => ['type' => 'integer', 'description' => 'Số lượng nhân viên top (mặc định 5)']
                ]
            ],
            [
                'name' => 'diagnose_workforce_shortage',
                'description' => 'Chẩn đoán đa nghiệp vụ nguyên nhân thiếu nhân sự trong ngày: kết hợp đối chiếu nhu cầu ca (NhuCauCa), phân công thực tế (PhanCongCa), đơn nghỉ phép (YeuCauNghi) và ca mở (CaTrong).',
                'parameters' => [
                    'date' => ['type' => 'string', 'required' => true, 'description' => 'Ngày cần chẩn đoán YYYY-MM-DD']
                ]
            ],
            [
                'name' => 'get_weekly_workforce_report',
                'description' => 'Báo cáo tuần điều hành nhân sự tổng hợp: tổng nhân sự Staff, tổng ca phân công, số ca thiếu người, tỷ lệ đúng giờ, biểu đồ phân bố ca theo ngày (bar_shifts_by_day) và top 5 nhân sự cống hiến.',
                'parameters' => [
                    'start_date'   => ['type' => 'string', 'required' => true, 'description' => 'Ngày đầu tuần YYYY-MM-DD'],
                    'end_date'     => ['type' => 'string', 'required' => true, 'description' => 'Ngày cuối tuần YYYY-MM-DD'],
                    'period_label' => ['type' => 'string', 'description' => 'Nhãn thời gian hiển thị (ví dụ "từ 16/11/2026 đến 22/11/2026")']
                ]
            ],
            [
                'name' => 'get_seven_days_summary',
                'description' => 'Báo cáo tổng kết và đánh giá tình hình làm việc 7 ngày qua kèm 3 biểu đồ Recharts (bar_completion, bar_late, bar_hours).',
                'parameters' => [
                    'start_date' => ['type' => 'string', 'required' => true, 'description' => 'Ngày bắt đầu YYYY-MM-DD'],
                    'end_date'   => ['type' => 'string', 'required' => true, 'description' => 'Ngày kết thúc YYYY-MM-DD']
                ]
            ],
            [
                'name' => 'get_schedule_constraints',
                'description' => 'Tra cứu các nguyên tắc và 9 quy tắc ràng buộc xếp lịch tự động (Hard & Soft Constraints) trong hệ thống.',
                'parameters' => []
            ],
            [
                'name' => 'get_replacement_guidance',
                'description' => 'Xem quy trình và 4 tiêu chí cốt lõi của tính năng AI gợi ý nhân viên thay ca tự động.',
                'parameters' => []
            ]
        ];
    }

    /**
     * Thực thi một công cụ nghiệp vụ với tham số đã kiểm tra
     */
    public function executeTool(string $toolName, array $params = []): array
    {
        switch ($toolName) {
            case 'get_staff_list':
                $status = $params['status'] ?? 'ACTIVE';
                $limit = (int)($params['limit'] ?? 50);
                return [
                    'tool' => $toolName,
                    'topic' => 'EMPLOYEES',
                    'title' => 'Danh sách nhân sự đang hoạt động (Staff)',
                    'data'  => $this->dataProvider->getStaffList($status, $limit)
                ];

            case 'find_staff_profile':
                $query = (string)($params['query'] ?? '');
                $staff = $this->dataProvider->findStaffByNameOrCode($query);
                if (!$staff) {
                    return [
                        'tool' => $toolName,
                        'topic' => 'SINGLE_EMPLOYEE',
                        'title' => "Thông tin nhân viên {$query}",
                        'data'  => null,
                        'message' => "Không tìm thấy nhân viên nào phù hợp với từ khóa '{$query}'."
                    ];
                }
                $profile = $this->dataProvider->getStaffWorkProfile($staff['nhan_vien_id'], $params['from_date'] ?? null, $params['to_date'] ?? null);
                return [
                    'tool' => $toolName,
                    'topic' => 'SINGLE_EMPLOYEE',
                    'title' => "Hồ sơ công việc của nhân viên {$staff['ho_ten']}",
                    'data'  => $profile
                ];

            case 'get_schedule_by_date':
                $date = (string)($params['date'] ?? date('Y-m-d'));
                $shiftName = $params['shift_name'] ?? null;
                $shifts = $this->dataProvider->getScheduleByDate($date, $shiftName);
                $dateLabel = $this->dataProvider->formatDate($date);
                return [
                    'tool' => $toolName,
                    'topic' => 'TODAY_SCHEDULE',
                    'title' => "Lịch làm việc ngày {$dateLabel}" . ($shiftName ? " ({$shiftName})" : ''),
                    'data'  => $shifts
                ];

            case 'get_staff_schedule':
                $nvId = (int)($params['nhan_vien_id'] ?? 0);
                $from = (string)($params['from_date'] ?? date('Y-m-d'));
                $to = (string)($params['to_date'] ?? date('Y-m-d'));
                $shifts = $this->dataProvider->getStaffSchedule($nvId, $from, $to);
                $staff = $this->dataProvider->findStaffByNameOrCode("NV{$nvId}");
                return [
                    'tool' => $toolName,
                    'topic' => 'SINGLE_EMPLOYEE',
                    'title' => "Lịch làm việc của nhân viên " . ($staff['ho_ten'] ?? "NV{$nvId}"),
                    'staff' => $staff,
                    'data'  => $shifts
                ];

            case 'get_unassigned_staff':
                $weekMonday = (string)($params['week_monday'] ?? date('Y-m-d'));
                $unassigned = $this->dataProvider->getUnassignedStaff($weekMonday);
                return [
                    'tool' => $toolName,
                    'topic' => 'UNASSIGNED_STAFF',
                    'title' => "Danh sách nhân viên chưa được phân công ca nào",
                    'data'  => $unassigned
                ];

            case 'compare_weekly_schedules':
                $w1 = (string)($params['week1_monday'] ?? date('Y-m-d'));
                $w2 = (string)($params['week2_monday'] ?? date('Y-m-d', strtotime('-1 week')));
                $comparison = $this->dataProvider->compareWeeklySchedules($w1, $w2);
                return [
                    'tool' => $toolName,
                    'topic' => 'SCHEDULE_COMPARISON',
                    'title' => 'So sánh lịch làm việc giữa 2 tuần',
                    'data'  => $comparison
                ];

            case 'get_open_shifts':
                $from = (string)($params['from_date'] ?? date('Y-m-d'));
                $to = (string)($params['to_date'] ?? date('Y-m-d', strtotime('+6 days')));
                $onlyUnclaimed = (bool)($params['only_unclaimed'] ?? false);
                $shifts = $this->dataProvider->getOpenShifts($from, $to, $onlyUnclaimed);
                return [
                    'tool' => $toolName,
                    'topic' => $onlyUnclaimed ? 'OPEN_SHIFTS_UNCLAIMED' : 'SHORTAGE_SHIFTS',
                    'title' => $onlyUnclaimed ? 'Danh sách ca mở chưa có người đăng ký' : 'Danh sách ca trực đang thiếu người',
                    'data'  => $shifts
                ];

            case 'get_staff_availability':
                $dow = (int)($params['day_of_week'] ?? 1);
                $week = $params['week_monday'] ?? null;
                $rows = $this->dataProvider->getAvailabilityByDay($dow, null, $week);
                $dayLabel = ($dow === 1 || $dow === 8) ? 'Chủ nhật' : ($dow === 7 ? 'Thứ Bảy' : "Thứ {$dow}");
                return [
                    'tool' => $toolName,
                    'topic' => 'AVAILABILITY',
                    'title' => "Danh sách nhân viên đăng ký làm {$dayLabel}",
                    'data'  => $rows
                ];

            case 'get_active_leaves_today':
                $date = (string)($params['date'] ?? date('Y-m-d'));
                $leaves = $this->dataProvider->getActiveLeavesOnDate($date);
                return [
                    'tool' => $toolName,
                    'topic' => 'LEAVE',
                    'title' => "Danh sách nhân viên xin nghỉ ngày {$this->dataProvider->formatDate($date)}",
                    'data'  => $leaves
                ];

            case 'get_leaves_by_range':
                $from = (string)($params['from_date'] ?? date('Y-m-d'));
                $to = (string)($params['to_date'] ?? date('Y-m-d', strtotime('+6 days')));
                $leaves = $this->dataProvider->getLeavesByRange($from, $to);
                return [
                    'tool' => $toolName,
                    'topic' => 'LEAVE',
                    'title' => "Danh sách nhân viên xin nghỉ ({$this->dataProvider->formatDateRange($from, $to)})",
                    'data'  => $leaves
                ];

            case 'get_pending_leaves':
                $pending = $this->dataProvider->getPendingLeaves();
                return [
                    'tool' => $toolName,
                    'topic' => 'PENDING_LEAVES',
                    'title' => 'Danh sách đơn xin nghỉ đang chờ phê duyệt',
                    'data'  => $pending
                ];

            case 'get_shift_exchanges':
                $status = $params['status'] ?? null;
                $exchanges = $this->dataProvider->getShiftExchanges($status);
                return [
                    'tool' => $toolName,
                    'topic' => 'SHIFT_EXCHANGE',
                    'title' => 'Danh sách yêu cầu đổi ca',
                    'data'  => $exchanges
                ];

            case 'get_today_attendance_summary':
                $date = (string)($params['date'] ?? date('Y-m-d'));
                $summary = $this->dataProvider->getTodayAttendanceSummary($date);
                return [
                    'tool' => $toolName,
                    'topic' => 'TOTAL_ATTENDANCE',
                    'title' => "Thống kê lượt chấm công ngày {$this->dataProvider->formatDate($date)}",
                    'stats' => [
                        'total'      => $summary['tong_so'],
                        'completed'  => $summary['hoan_thanh'],
                        'missingOut' => $summary['thieu_ra'],
                        'onTime'     => $summary['dung_gio'],
                        'late'       => $summary['di_tre'],
                    ],
                    'data' => $summary['danh_sach']
                ];

            case 'get_late_attendance_list':
                $from = (string)($params['from_date'] ?? date('Y-m-d'));
                $to = (string)($params['to_date'] ?? date('Y-m-d'));
                $lateList = $this->dataProvider->getDetailedLateAttendance($from, $to);
                return [
                    'tool' => $toolName,
                    'topic' => 'LATE_ATTENDANCE',
                    'title' => 'Danh sách nhân viên đi trễ',
                    'data'  => $lateList
                ];

            case 'get_work_hours_summary':
                $from = (string)($params['from_date'] ?? date('Y-m-d'));
                $to = (string)($params['to_date'] ?? date('Y-m-d', strtotime('+6 days')));
                $metrics = $this->dataProvider->getAttendanceMetrics($from, $to);
                return [
                    'tool' => $toolName,
                    'topic' => 'WORK_HOURS',
                    'title' => "Tổng hợp giờ làm việc của nhân viên ({$this->dataProvider->formatDateRange($from, $to)})",
                    'data'  => $metrics
                ];

            case 'get_top_late_staff':
                $from = (string)($params['from_date'] ?? date('Y-m-01'));
                $to = (string)($params['to_date'] ?? date('Y-m-t'));
                $limit = (int)($params['limit'] ?? 5);
                $top = $this->dataProvider->getTopLateStaff($from, $to, $limit);
                return [
                    'tool' => $toolName,
                    'topic' => 'TOP_LATE_STAFF',
                    'title' => 'Top nhân viên đi trễ nhiều nhất',
                    'data'  => $top
                ];

            case 'diagnose_workforce_shortage':
                $date = (string)($params['date'] ?? date('Y-m-d'));
                $diag = $this->dataProvider->getDailyShortageDiagnostic($date);
                return [
                    'tool' => $toolName,
                    'topic' => 'SHORTAGE_DIAGNOSTIC',
                    'title' => "Chẩn đoán nguyên nhân thiếu nhân sự ngày {$this->dataProvider->formatDate($date)}",
                    'data'  => $diag
                ];

            case 'get_weekly_workforce_report':
                $start = (string)($params['start_date'] ?? date('Y-m-d'));
                $end = (string)($params['end_date'] ?? date('Y-m-d', strtotime('+6 days')));
                $label = $params['period_label'] ?? "từ {$this->dataProvider->formatDate($start)} đến {$this->dataProvider->formatDate($end)}";
                $report = $this->dataProvider->getWeeklyWorkforceReport($start, $end, $label);
                return [
                    'tool' => $toolName,
                    'topic' => 'WEEKLY_WORKFORCE_REPORT',
                    'title' => "Báo cáo điều hành nhân sự tuần ({$label})",
                    'data'  => $report
                ];

            case 'get_seven_days_summary':
                $start = (string)($params['start_date'] ?? date('Y-m-d', strtotime('-6 days')));
                $end = (string)($params['end_date'] ?? date('Y-m-d'));
                $report = $this->dataProvider->getSevenDaysSummaryReport($start, $end);
                return [
                    'tool' => $toolName,
                    'topic' => 'WEEKLY_SUMMARY',
                    'title' => 'Báo cáo tổng kết và đánh giá tình hình làm việc 7 ngày qua',
                    'data'  => $report
                ];

            case 'get_schedule_constraints':
                $constraints = $this->dataProvider->getScheduleExplanationConstraints();
                return [
                    'tool' => $toolName,
                    'topic' => 'SCHEDULE_EXPLANATION',
                    'title' => 'Cơ sở và nguyên tắc thuật toán tạo lịch tự động',
                    'data'  => $constraints
                ];

            case 'get_replacement_guidance':
                return [
                    'tool' => $toolName,
                    'topic' => 'REPLACEMENT_GUIDANCE',
                    'title' => 'Quy trình và tiêu chí đề xuất nhân viên thay ca tự động',
                    'data'  => [
                        'message' => 'Hệ thống Smart Scheduling hỗ trợ tính năng AI đề xuất người thay ca thông minh trực tiếp tại phân hệ Quản lý đơn nghỉ phép (/manager/leave).',
                        'criteria' => [
                            'Cùng vị trí / chuyên môn (Role Tag) với ca trực cần thay.',
                            'Nhân viên đã đăng ký trạng thái Khả dụng (Available) cho khung giờ đó.',
                            'Không bị trùng lịch hoặc vi phạm thời gian nghỉ tối thiểu (12 giờ giữa 2 ca).',
                            'Ưu tiên nhân viên có số giờ làm tích lũy thấp hơn để đảm bảo tính công bằng.',
                        ],
                        'action_url' => '/manager/leave',
                    ]
                ];

            default:
                throw new \InvalidArgumentException("Công cụ '{$toolName}' không được hỗ trợ.");
        }
    }
}

