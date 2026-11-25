# BÁO CÁO HOÀN THIỆN PHÂN HỆ TÍNH LƯƠNG MANAGER

**Dự án:** Smart Scheduling 2  
**Thời gian hoàn thành:** 12/11/2026  
**Người thực hiện:** Antigravity Agent  
**Trạng thái kiểm thử:** 100% PASS  

---

## 1. TỔNG QUAN YÊU CẦU & KẾT QUẢ ĐẠT ĐƯỢC

Phân hệ Tính lương Manager (US27, US28) đã được chuyển đổi hoàn toàn từ dữ liệu Mock sang **dữ liệu thực tế 100% (Single Source of Truth)** từ chấm công thực tế đã đối soát, hợp đồng nhân viên, cấu hình ngày lễ hệ thống và dữ liệu ca trực mở có thưởng.

### Các điểm hoàn thiện cốt lõi:
1. **Dữ liệu thật 100%:** Giờ công lấy từ chấm công thực tế đã đối soát (`cham_congs`), mức lương giờ lấy từ hợp đồng (`nhan_viens.muc_luong_gio`), ngày lễ lấy từ Cấu hình chung (`rang_buoc`), thưởng ca mở lấy từ `dang_ky_ca_trongs` đã duyệt. Loại bỏ toàn bộ mock và hardcode.
2. **Công thức tính lương chuẩn hóa:**
   $$\text{Tổng lương} = \text{Lương giờ thường} + \text{Tiền lương ngày lễ} + \text{Thưởng ca trực mở}$$
3. **Bỏ hoàn toàn ca đêm:** Không tính riêng giờ ca đêm, bỏ hoàn toàn khoản tăng theo hệ số ca đêm trên cả UI, API và Excel.
4. **Không tính trùng tiền ngày lễ:** Đọc đúng cấu hình ngày lễ trong Cấu hình chung (`GENERAL_SETTINGS`). Lương thường đã bao gồm 100% lương cơ bản theo giờ thực tế, tiền ngày lễ chỉ tính phần phụ trội $(hMultiplier - 1.0) \times \text{Lương giờ} \times \text{Giờ lễ}$.
5. **Thưởng ca trực mở chính xác:** Chỉ tính khi nhân viên có đăng ký ca mở hợp lệ ở trạng thái `APPROVED` và ca mở có `tien_thuong > 0`, không cộng trùng lặp ca, không có thì bằng 0.
6. **Xuất Excel chuyên nghiệp:** Định dạng đúng 12 cột quy định, chân bảng có tổng cộng, định dạng tiền tệ VND, không có cột ca đêm, tên file chuẩn: `BANG_LUONG_THANG_MM_YYYY.xlsx`.
7. **Chốt kỳ lương an toàn (Snapshot Immuntability):** Kiểm tra điều kiện nghiêm ngặt trước khi chốt (chấm công đã đối soát, không thiếu giờ vào/ra, lương hợp đồng hợp lệ, chống chốt trùng). Dùng Database Transaction để lưu snapshot. Sau khi chốt, dữ liệu nguồn thay đổi không làm thay đổi số liệu snapshot.

---

## 2. DANH SÁCH FILE & THÀNH PHẦN ĐÃ CHỈNH SỬA / THÊM MỚI

### 2.1. Backend (Laravel - `Be_tao_lich`)

| Thành phần | Đường dẫn file | Mô tả thao tác |
|---|---|---|
| **Migration** | `database/migrations/2026_11_12_000002_enhance_bang_luongs_table.php` | Thêm các cột snapshot vào bảng `bang_luongs`: `luong_thuong`, `gio_le`, `tien_le`, `thuong_ca_mo`, `nguoi_chot_id`, `thoi_gian_chot`, `ky_luong`, `snapshot_data`. |
| **Model** | `app/Models/BangLuong.php` | Bổ sung fillable, casts cho dữ liệu số, ngày giờ và quan hệ `nhanVien()`, `nguoiChot()`. |
| **Service** | `app/Services/BangLuongService.php` | **Tạo mới:** Xây dựng lõi tính lương từ chấm công thực tế, tính lương thường, ngày lễ theo Cấu hình chung, thưởng ca mở, kiểm tra đối soát và chốt sổ snapshot bằng Database Transaction. |
| **Controller** | `app/Http/Controllers/QuanLy/BangLuongController.php` | **Tạo mới:** Controller cho Quản lý gồm `summary()`, `payslip()`, `lock()`. |
| **Routes** | `routes/api.php` | Khai báo 8 route tính lương trong nhóm middleware `role:MANAGER`, bảo vệ quyền truy cập chỉ dành cho Quản lý. |
| **Automated Tests** | `tests/Feature/ManagerPayrollTest.php` | **Tạo mới:** Bộ 5 Feature Tests kiểm tra toàn bộ 9 tiêu chí kỹ thuật. |

### 2.2. Frontend (React Vite - `smart-scheduling`)

| Thành phần | Đường dẫn file | Mô tả thao tác |
|---|---|---|
| **Service** | `src/services/payrollService.js` | Thay thế các hàm mock bằng các API calls thực tế tới Backend Laravel (`/manager/payroll/summary`, `/payslip`, `/lock`). |
| **Columns** | `src/pages/manager/payroll/payrollColumns.jsx` | Xóa bỏ cột `Giờ ca đêm`, xóa `Tăng theo hệ số ca đêm`. Thêm cột `Tiền ngày lễ`, giữ Lương thường, Thưởng ca mở, Tổng lương. |
| **Page** | `src/pages/manager/payroll/PayrollPage.jsx` | Xóa card "Tăng theo hệ số ca đêm", cập nhật 6 thẻ thống kê chuẩn (Số NV, Tổng chi phí, Lương thường, Tiền ngày lễ, Thưởng ca mở, Giờ thực tế). Bổ sung badge và modal chốt kỳ an toàn. |
| **Modal Chi tiết** | `src/pages/manager/payroll/PayrollDetailModal.jsx` | Loại bỏ phụ cấp ca đêm, hiển thị trực quan các thành phần lương: Giờ thực tế, Lương thường, Tiền ngày lễ, Thưởng ca mở, Tổng lương. |
| **Xuất Excel** | `src/pages/manager/payroll/exportPayrollExcel.js` | Hoàn thiện hàm xuất Excel dùng thư viện `xlsx`: Chuẩn hóa 12 cột, định dạng VND, xuất đúng kỳ, ghi rõ CHƯA CHỐT hoặc ĐÃ CHỐT, tên file `BANG_LUONG_THANG_MM_YYYY.xlsx`. |
| **Unit Test** | `tests/test_payroll_excel.js` | Test xác minh cấu trúc file Excel, tên file, không có cột ca đêm và khớp số liệu. |

---

## 3. API, CONTROLLER & SERVICE ĐÃ TRIỂN KHAI

### 3.1. Danh sách API Routes (`Be_tao_lich/routes/api.php`)

Tất cả các route đều nằm trong middleware: `auth:sanctum`, `must_change_password`, `role:MANAGER`.

| Phương thức | URI | Controller & Hàm | Chức năng |
|---|---|---|---|
| `GET` | `/api/manager/payroll/summary` | `QuanLy\BangLuongController@summary` | Lấy bảng lương tổng hợp theo kỳ (kỳ tháng, tuần hoặc khoảng ngày). Tự động trả về snapshot nếu kỳ đã chốt. |
| `GET` | `/api/manager/payroll` | `QuanLy\BangLuongController@index` | Alias của summary. |
| `GET` | `/api/manager/payroll/{id}/payslip` | `QuanLy\BangLuongController@payslip` | Chi tiết phiếu lương từng ca làm việc và thưởng ca mở của 1 nhân viên. |
| `POST` | `/api/manager/payroll/lock` | `QuanLy\BangLuongController@lock` | Chốt sổ kỳ lương, chụp snapshot bất biến vào Database bằng Transaction. |
| `GET/POST`| `/api/payroll/*` | `QuanLy\BangLuongController` | Các alias tương thích rút gọn cho Manager. |

---

## 4. CÔNG THỨC & QUY TẮC TÍNH TOÁN LƯƠNG

### 4.1. Công thức tổng quát

$$\mathbf{T\ổng\ l\ương} = \mathbf{L\ương\ gi\ờ\ th\ư\ờng} + \mathbf{Ti\ền\ l\ương\ ng\ày\ l\ễ} + \mathbf{Th\ư\ởng\ ca\ tr\ực\ m\ở}$$

1. **Giờ thực tế ($H_{\text{thực tế}}$):**
   - Lấy từ chấm công thực tế đã đối soát trong bảng `cham_congs` (`gio_vao` và `gio_ra` hợp lệ).
   - $H_{\text{thực tế}} = \sum \frac{\text{diffInMinutes}(\text{gio\_vao}, \text{gio\_ra})}{60}$ (làm tròn 2 chữ số thập phân).
   - Không lấy giờ phân công dự kiến. Ca thiếu giờ vào hoặc giờ ra bị coi là chưa đối soát hoàn chỉnh.
2. **Lương giờ hợp đồng ($W$):**
   - Lấy từ `nhan_viens.muc_luong_gio`. Không hardcode, không dùng giá trị giả lập.
3. **Lương giờ thường ($P_{\text{thường}}$):**
   $$P_{\text{thường}} = \text{round}(H_{\text{thực tế}} \times W)$$
4. **Bỏ hoàn toàn ca đêm:**
   - Hệ số ca đêm (`he_so_luong` của ca đêm) bị loại bỏ hoàn toàn khỏi công thức tính lương.
   - Không có phụ trội hay tách riêng giờ đêm.
5. **Tiền lương ngày lễ ($P_{\text{lễ}}$):**
   - Đọc danh sách ngày lễ và hệ số ngày lễ từ bảng `rang_buoc` (mã `GENERAL_SETTINGS` -> `holidays` và `holidayMultiplier = 1.5`).
   - Với mỗi ca làm việc hoàn thành diễn ra vào ngày lễ:
     $$\text{Hệ số phụ trội} = \max(0.0, \text{holidayMultiplier} - 1.0) = 1.5 - 1.0 = 0.5$$
     $$P_{\text{lễ}} = \text{round}(H_{\text{lễ}} \times W \times 0.5)$$
   - *Đảm bảo không tính trùng tiền:* Vì 100% lương cơ bản của giờ lễ đã được tính trong $P_{\text{thường}}$, phần $P_{\text{lễ}}$ chỉ tính đúng 50% phụ trội ngày lễ theo cấu hình.
   - Khi đó, thu nhập giờ làm ngày lễ thực tế nhận được là: $1.0 + 0.5 = 1.5 \times W$ (chuẩn 150%).
6. **Thưởng ca trực mở ($B_{\text{ca mở}}$):**
   - Lấy từ các đơn nhận ca trực mở có `dang_ky_ca_trongs.trang_thai = 'APPROVED'`, liên kết `ca_trongs.tien_thuong > 0` và ngày làm rơi vào kỳ tính lương.
   - Loại trừ trùng lặp ca (distinct `ca_trong_id`), không có thưởng thì bằng 0.

---

## 5. XUẤT EXCEL & CHỐT KỲ LƯƠNG

### 5.1. Quy cách Xuất Excel (`exportPayrollExcel.js`)
- **Tên file:** `BANG_LUONG_THANG_MM_YYYY.xlsx` (Ví dụ: `BANG_LUONG_THANG_10_2026.xlsx`).
- **Thư viện:** Sử dụng `xlsx` đã cài sẵn trong dự án.
- **Cấu trúc cột:** Đúng 12 cột theo thứ tự:
  1. `STT`
  2. `Mã NV`
  3. `Họ tên`
  4. `Hợp đồng`
  5. `Giờ thực tế`
  6. `Giờ lễ`
  7. `Lương giờ`
  8. `Lương thường`
  9. `Tiền lễ`
  10. `Thưởng ca mở`
  11. `Tổng lương`
  12. `Trạng thái kỳ`
- **Hàng tổng cộng chân bảng:** Tổng nhân viên, tổng giờ thực tế, tổng giờ lễ, tổng lương thường, tổng tiền lễ, tổng thưởng và tổng chi phí lương.
- **Trạng thái kỳ:** Ghi rõ "ĐÃ CHỐT" nếu kỳ đã được lưu snapshot, hoặc "CHƯA CHỐT" nếu là kỳ tạm tính.
- **Định dạng:** Định dạng số tiền tệ VND có dấu phân cách hàng nghìn (`#,##0 ₫`).

### 5.2. Cơ chế Chốt kỳ lương (Snapshot Immutability)
- **Kiểm tra tiên quyết trước khi chốt:**
  - Chấm công đã đối soát hoàn tất: Nếu còn ca thiếu giờ ra (`Missing-Checkout > 0`), Backend từ chối chốt.
  - Hợp đồng nhân viên hợp lệ: Mọi nhân viên có giờ công phải có `muc_luong_gio > 0`.
  - Kỳ chưa chốt: Kiểm tra trong bảng `bang_luongs`, nếu đã có bản ghi `LOCKED` thì từ chối ngay lập tức (chống chốt trùng).
- **Lưu Snapshot trong Database Transaction:**
  - Sử dụng `DB::beginTransaction()` và `DB::commit()`.
  - Lưu vào bảng `bang_luongs` chi tiết từng nhân viên: giờ công, lương giờ, lương thường, giờ lễ, tiền lễ, thưởng ca mở, tổng lương, `nguoi_chot_id`, `thoi_gian_chot = now()`, `trang_thai = 'LOCKED'` và toàn bộ dữ liệu phiếu lương dưới dạng `snapshot_data` (JSON).
- **Bảo toàn Snapshot sau khi chốt:**
  - Khi xem lại hoặc xuất Excel kỳ đã chốt: Backend đọc trực tiếp từ bảng `bang_luongs` snapshot.
  - Mọi thay đổi sau đó đối với dữ liệu nguồn (chấm công, phân công ca, cấu hình lương) **hoàn toàn không làm ảnh hưởng hay thay đổi số liệu kỳ đã chốt**.
  - Không có nút tự ý mở khóa trên UI (quy định quy trình kiểm toán riêng biệt).

---

## 6. KẾT QUẢ KIỂM THỬ (TEST RESULTS)

Đã chạy toàn bộ bộ kiểm thử tự động xác minh 9 tiêu chí bắt buộc:

| STT | Tiêu chí kiểm tra bắt buộc | Kịch bản kiểm thử | Kết quả |
|:---:|---|---|:---:|
| **1** | **10 giờ × 28.000 = 280.000 đồng** | Nhân viên làm 2 ca tổng cộng 10 giờ, mức lương hợp đồng 28.000đ/h. Backend tính đúng lương thường là 280.000đ. | **PASS** |
| **2** | **Có thưởng 50.000 → tổng 330.000 đồng** | Nhân viên nhận ca mở được duyệt có thưởng 50.000đ. Tổng lương = 280.000 + 50.000 = 330.000đ. | **PASS** |
| **3** | **Ca đêm không phát sinh phụ trội** | Ca làm việc ban đêm (22:00 - 03:00) có hệ số ca mẫu 1.3 trong DB, nhưng không tính phụ cấp ca đêm (phụ trội ca đêm = 0). | **PASS** |
| **4** | **Ngày lễ tính đúng cấu hình chung** | Ca làm việc ngày 01/05 (Quốc tế Lao động, hệ số lễ 1.5 trong `GENERAL_SETTINGS`). 4 giờ × 20.000đ/h: Lương thường 80.000đ, tiền lễ phụ trội 40.000đ, tổng đúng 120.000đ. | **PASS** |
| **5** | **Thưởng ca mở đúng trạng thái, không cộng trùng** | 1 ca mở trạng thái `APPROVED` (40.000đ) và 1 ca mở `PENDING` (50.000đ). Hệ thống chỉ cộng đúng 40.000đ, bỏ qua ca chưa duyệt. | **PASS** |
| **6** | **Excel khớp dữ liệu Backend** | File Excel được xuất đúng 12 cột, định dạng VND, có hàng tổng cộng khớp 100% với số liệu Backend. | **PASS** |
| **7** | **Chốt thành công, chốt lần hai bị từ chối** | Chốt kỳ lương lần đầu trả về HTTP 200 `status: true`. Gửi request chốt lần hai bị chặn với HTTP 422 ("Kỳ lương đã được chốt trước đó"). | **PASS** |
| **8** | **Dữ liệu nguồn thay đổi không làm snapshot thay đổi** | Sau khi chốt kỳ, sửa đổi giờ chấm công trong database từ 5h thành 10h. Truy vấn lại bảng lương kỳ đó vẫn giữ nguyên snapshot 5h = 125.000đ. | **PASS** |
| **9** | **Staff không truy cập API lương Manager** | Tài khoản có vai trò `STAFF` gọi API `/api/manager/payroll/summary` và `/lock` bị từ chối với HTTP 403 Forbidden. | **PASS** |

### Output chạy Test thực tế:
- **PHPUnit Feature Tests:** `OK (5 tests, 23 assertions)` - 100% PASS.
- **Node.js Excel Test:** `ok 1 - Xuất Excel: đúng cột, tên file BANG_LUONG_THANG_MM_YYYY.xlsx, không có cột ca đêm` - 100% PASS.
- **Vite Production Build:** `✓ built in 2.99s` - 0 lỗi biên dịch.

---

## 7. KẾT LUẬN

Phân hệ Tính lương Manager trong dự án Smart Scheduling đã được hoàn thiện trọn vẹn, đáp ứng toàn diện và chặt chẽ mọi tiêu chuẩn nghiệp vụ, kỹ thuật, dữ liệu thực tế và an toàn giao dịch database theo đúng yêu cầu đã đề ra.

