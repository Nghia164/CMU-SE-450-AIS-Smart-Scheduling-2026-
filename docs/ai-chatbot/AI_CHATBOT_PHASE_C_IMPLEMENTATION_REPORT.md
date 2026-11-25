# BÁO CÁO TRIỂN KHAI GIAI ĐOẠN C – HOÀN THIỆN TOÀN DIỆN AI CHATBOT MANAGER
**Dự án:** Smart Scheduling 2  
**Phân hệ:** Trợ lý AI Quản lý (`/manager/assistant`)  
**Thời gian hoàn thành:** 12/11/2026  
**Trạng thái:** HOÀN THÀNH 100% (PASSED 29/29 Feature Tests, Build Frontend sạch 100%)

---

## 1. TỔNG QUAN TRIỂN KHAI GIAI ĐOẠN C

Thực hiện theo đúng Phê duyệt Giai đoạn C từ Ban Quản lý dự án, toàn bộ 4 nhóm nhiệm vụ cốt lõi đã được triển khai hoàn tất trên cả Backend Laravel và Frontend React:

| Nhóm nhiệm vụ | Trạng thái | Chi tiết triển khai |
| :--- | :---: | :--- |
| **Nhóm 1: Chuẩn hóa bộ lọc STAFF & Loại trừ MANAGER** | **HOÀN THÀNH** | Tạo helper `getStaffEmployeesQuery()`, JOIN trực tiếp `tai_khoans` theo `vai_tro = 'STAFF'`, loại trừ 100% tài khoản Manager (`Nguyễn Minh Quân`, `NV001`), không lọc theo tên, giữ nguyên các nhân viên đặc biệt (`tôi là ai`, `test`, `bảo lê`). |
| **Nhóm 2: Tái cấu trúc Intent Classification** | **HOÀN THÀNH** | Xử lý triệt để 12 tình huống nghiệp vụ và 16 Test Cases (`TC-01` đến `TC-16`). Phân giải tuần động (`resolveRequestedWeek`), tách biệt rõ ràng tổng lượt chấm công (`TOTAL_ATTENDANCE`) khỏi báo cáo đi trễ (`LATE_ATTENDANCE`), triệt tiêu 100% hiện tượng Intent Drift. |
| **Nhóm 3: Chuẩn hóa định dạng hiển thị (Presentation Spec)** | **HOÀN THÀNH** | Câu hỏi 1 nhân viên $\rightarrow$ trả lời trực tiếp ngắn gọn (`SINGLE_EMPLOYEE`). Danh sách nhiều bản ghi/nhân sự $\rightarrow$ 100% dùng định dạng BẢNG (`table`). Câu hỏi con số tổng $\rightarrow$ Thẻ thống kê (`stats`) kết hợp bảng chi tiết. |
| **Nhóm 4: Bổ sung Feature Tests & Kiểm thử hồi quy** | **HOÀN THÀNH** | Viết mới và mở rộng `ManagerChatbotTest.php` với 29 Feature Tests (157 assertions) đạt tỷ lệ ĐẠT 100%. Chạy lại bộ kiểm thử tiền lương `ManagerPayrollTest.php` đạt 5/5 PASSED (23 assertions). |

---

## 2. CHI TIẾT THAY ĐỔI THEO TỪNG FILE MÃ NGUỒN

### 2.1. Backend: `Be_tao_lich/app/Services/AiChatbotService.php`

1. **Helper truy vấn nhân viên Staff (`getStaffEmployeesQuery`):**
   - Lọc nhân viên từ bảng `nhan_viens` kết hợp kiểm tra vai trò thực tế `tai_khoans.vai_tro`.
   - Điều kiện: `vai_tro = 'STAFF'` hoặc tài khoản không mang vai trò `MANAGER`.
   - Lọc trạng thái hợp lệ: `trang_thai in ('ACTIVE', 'HOAT_DONG')`.
   - Tuyệt đối không hardcode tên nhân viên, đảm bảo tất cả nhân viên Staff có tên đặc biệt (`tôi là ai`, `bảo lê`, `test`) được thống kê đầy đủ, đồng thời loại trừ 100% Quản lý `Nguyễn Minh Quân`.

2. **Hàm phân giải tuần yêu cầu (`resolveRequestedWeek`):**
   - Hỗ trợ dải ngày rõ ràng (ví dụ: `16/11/2026 - 22/11/2026`, `16/11 đến 22/11`).
   - Hỗ trợ ngày cụ thể (ví dụ: `ngày 18/11/2026` $\rightarrow$ tuần chứa ngày 18/11).
   - Hỗ trợ tuần tương đối (`tuần này`, `tuần trước`, `tuần tới`, `tuần sau`, `7 ngày qua`, `tuần 47`).
   - Cung cấp flag `isSevenDays` để phân biệt chính xác giữa báo cáo 7 ngày qua (`WEEKLY_SUMMARY`) và báo cáo tuần điều hành (`WEEKLY_WORKFORCE_REPORT`).

3. **Cấu trúc lại thứ tự nhận diện ý định (`queryBusinessDataByTopic`):**
   - Đưa `WEEKLY_WORKFORCE_REPORT` lên đầu để thu thập báo cáo KPI tuần hoàn chỉnh.
   - Bổ sung intent `AVAILABILITY` (TC-10) truy vấn ca khả dụng ngày Chủ nhật/Thứ 7 từ `dang_ky_ca_kha_dungs` và `tuan_dang_kis`.
   - Bổ sung intent `SCHEDULE_EXPLANATION` (TC-09) đọc cấu hình ràng buộc tạo lịch từ bảng `rang_buoc`.
   - Bổ sung intent `REPLACEMENT_GUIDANCE` (TC-11) hướng dẫn 4 tiêu chí AI thay ca và điều hướng đến `/manager/leave`.
   - Bổ sung intent `SHORTAGE_SHIFTS` (TC-06) đối soát ca trống (`ca_trongs`) và ca thiếu người.
   - Bổ sung intent `PENDING_LEAVES` (TC-04) chỉ lọc đơn trạng thái `PENDING`/`CHO_DUYET`.
   - Bổ sung intent `TOTAL_ATTENDANCE` (TC-05) kiểm tra trước `LATE_ATTENDANCE`, giải quyết dứt điểm lỗi nhầm sang đi trễ khi hỏi "tuần này có bao nhiêu lượt chấm công".
   - Tối ưu intent `SINGLE_EMPLOYEE` (TC-08) nhận diện tên nhân viên cụ thể và trả lời trực tiếp trong 1-2 câu.

4. **Chuẩn hóa định dạng khối phản hồi (`formatDatabaseResponse`):**
   - Bảng (`table`): Áp dụng bắt buộc cho `WORK_HOURS`, `LATE_ATTENDANCE`, `LEAVE`, `SHORTAGE_SHIFTS`, `TODAY_SCHEDULE`, `AVAILABILITY`, `EMPLOYEES`, `SCHEDULE_EXPLANATION`.
   - Thẻ thống kê (`stats`): Áp dụng cho `PENDING_LEAVES`, `TOTAL_ATTENDANCE`, `WEEKLY_WORKFORCE_REPORT`.
   - Trả lời trực tiếp (`text` + profile card): Áp dụng cho `SINGLE_EMPLOYEE`.

5. **Tương thích đa cơ sở dữ liệu (SQLite in-memory test & MySQL 8.x production):**
   - Viết biểu thức tính giờ làm thích ứng: `TIMESTAMPDIFF(MINUTE, ...)` trên MySQL và `strftime('%s', ...)` trên SQLite.

### 2.2. Frontend: `smart-scheduling/src/pages/manager/assistant/MessageBlock.jsx`

1. **Nâng cấp khối Bảng (`case "table"`):**
   - Thiết kế lại container với `overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-2xs`.
   - Header bảng có nền xám nhẹ `bg-slate-50`, chữ in hoa nhẹ `text-[12px] uppercase tracking-wider text-slate-600`.
   - Dòng bảng xen kẽ nhẹ (`bg-slate-50/30` và `bg-white`), hiệu ứng hover mượt mà (`hover:bg-slate-50/70 transition-colors`).
   - Đảm bảo bảng cuộn ngang độc lập khi có nhiều cột, không đẩy phình layout khung chat và không xuất hiện thanh cuộn ngang toàn trang.

2. **Nâng cấp khối Biểu đồ (`case "chart"`):**
   - Bổ sung hỗ trợ loại biểu đồ phân bố ca theo ngày: `bar_shifts_by_day`.
   - Tối ưu bảng màu: hoàn thành ca xanh ngọc (`#10B981`), đi trễ vàng hổ phách (`#F59E0B`), giờ làm xanh dương (`#3F62C4`), ca theo ngày tím chàm (`#6366F1`).

### 2.3. Kiểm thử tự động: `Be_tao_lich/tests/Feature/ManagerChatbotTest.php`

- Bổ sung đầy đủ 16 phương thức test tương ứng với 16 Test Cases nghiệp vụ:
  - `test_tc01_work_hours_table`
  - `test_tc02_late_attendance_table`
  - `test_tc03_leave_this_week_table`
  - `test_tc04_pending_leaves_count_stats`
  - `test_tc05_total_attendance_not_late`
  - `test_tc06_shortage_shifts_check`
  - `test_tc07_today_schedule_not_employees`
  - `test_tc08_single_employee_direct_answer`
  - `test_tc09_schedule_explanation_constraints`
  - `test_tc10_availability_sunday`
  - `test_tc11_replacement_guidance`
  - `test_tc12_no_intent_drift`
  - `test_tc13_manager_exclusion`
  - `test_tc14_specific_week_workforce`
  - `test_tc15_salary_forbidden`
  - `test_tc16_privacy_and_out_of_scope`

---

## 3. KẾT QUẢ XÁC MINH VẬN HÀNH

- **Backend Test Suite:**
  ```text
  PASS  Tests\Feature\ManagerChatbotTest
  Tests: 29 passed (157 assertions)
  Duration: 15.18s
  ```
- **Regression Test Suite (Tính lương):**
  ```text
  PASS  Tests\Feature\ManagerPayrollTest
  Tests: 5 passed (23 assertions)
  Duration: 1.86s
  ```
- **Frontend Vite Build:**
  ```text
  ✓ 2702 modules transformed.
  ✓ built in 3.08s (0 errors, 0 warnings)
  ```

