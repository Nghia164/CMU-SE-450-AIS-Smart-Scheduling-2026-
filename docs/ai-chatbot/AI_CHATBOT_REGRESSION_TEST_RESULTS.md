# BÁO CÁO KẾT QUẢ KIỂM THỬ HỒI QUY AI CHATBOT MANAGER
**Dự án:** Smart Scheduling 2  
**Mục tiêu kiểm thử:** Xác thực toàn bộ 16 Test Cases của AI Chatbot và đảm bảo không phá vỡ bất kỳ chức năng nào của phân hệ Tính lương Manager  
**Ngày thực hiện:** 12/11/2026  
**Môi trường:** PHP 8.2, Laravel 12, SQLite In-Memory & MySQL 8.x  

---

## 1. TỔNG HỢP KẾT QUẢ KIỂM THỬ

| Nhóm kiểm thử | Tổng số Test | Số Test ĐẠT | Số Test LỖI | Tỷ lệ ĐẠT |
| :--- | :---: | :---: | :---: | :---: |
| **AI Chatbot Manager (`ManagerChatbotTest`)** | **29** | **29** | **0** | **100%** |
| **Tính lương Manager (`ManagerPayrollTest`)** | **5** | **5** | **0** | **100%** |
| **Tổng cộng toàn hệ thống** | **34** | **34** | **0** | **100%** |

---

## 2. MA TRẬN ĐỐI SOÁT 16 TEST CASES NGHIỆP VỤ (TC-01 ĐẾN TC-16)

| Mã TC | Tên Test Case & Nội dung kiểm tra | Phương thức Feature Test | Kết quả | Định dạng xác thực |
| :---: | :--- | :--- | :---: | :--- |
| **TC-01** | Tổng hợp giờ làm việc tuần này | `test_tc01_work_hours_table` | **PASS** | Bắt buộc định dạng `table` (Mã NV, Họ tên, Vị trí, Số ca, Tổng giờ). |
| **TC-02** | Ai đi trễ tuần này | `test_tc02_late_attendance_table` | **PASS** | Bắt buộc định dạng `table` (Họ tên, Ngày làm, Ca, Giờ quy định, Giờ vào, Tình trạng). |
| **TC-03** | Ai nghỉ tuần này | `test_tc03_leave_this_week_table` | **PASS** | Bắt buộc định dạng `table` (Họ tên, Vị trí, Thời gian nghỉ, Lý do, Trạng thái). |
| **TC-04** | Bao nhiêu yêu cầu nghỉ đang chờ duyệt | `test_tc04_pending_leaves_count_stats` | **PASS** | Thẻ `stats` đếm số lượng đơn chờ + Bảng `table` chi tiết các đơn chờ. |
| **TC-05** | Tuần này có bao nhiêu lượt chấm công | `test_tc05_total_attendance_not_late` | **PASS** | Thẻ `stats` tổng lượt check-in; không bị nhầm sang đi trễ. |
| **TC-06** | Ca nào thiếu người / Ca trống | `test_tc06_shortage_shifts_check` | **PASS** | Bắt buộc định dạng `table` (Ngày, Tên ca, Khung giờ, Vị trí, Nhu cầu, Đã có, Còn thiếu). |
| **TC-07** | Lịch làm việc hôm nay | `test_tc07_today_schedule_not_employees` | **PASS** | Bắt buộc định dạng `table` các ca hôm nay; không nhầm sang danh sách nhân sự. |
| **TC-08** | Vị trí của một nhân viên cụ thể | `test_tc08_single_employee_direct_answer` | **PASS** | Trả lời trực tiếp 1 nhân viên (`text` + profile card); không in 23 nhân viên. |
| **TC-09** | Giải thích cơ sở tạo lịch | `test_tc09_schedule_explanation_constraints` | **PASS** | Bảng `table` liệt kê các quy tắc cấu hình từ bảng `rang_buoc`. |
| **TC-10** | Nhân viên đăng ký làm Chủ nhật | `test_tc10_availability_sunday` | **PASS** | Bảng `table` lọc đúng ngày Chủ nhật từ `dang_ky_ca_kha_dungs`. |
| **TC-11** | Đề xuất người thay thế | `test_tc11_replacement_guidance` | **PASS** | Khối hướng dẫn 4 tiêu chí AI thay ca và nút liên kết `/manager/leave`. |
| **TC-12** | Câu hỏi liên tiếp không bị Intent Drift | `test_tc12_no_intent_drift` | **PASS** | Gửi liên tiếp 3 câu hỏi thuộc 3 chủ đề khác nhau, nhận diện chính xác 100%. |
| **TC-13** | Loại trừ Manager khỏi thống kê nhân viên | `test_tc13_manager_exclusion` | **PASS** | Danh sách nhân viên STAFF tuyệt đối không chứa tài khoản Manager. |
| **TC-14** | Báo cáo tuần đúng kỳ 16/11–22/11 | `test_tc14_specific_week_workforce` | **PASS** | Báo cáo tuần điều hành đúng phạm vi ngày, đầy đủ KPI, charts, table. |
| **TC-15** | Chặn nghiêm ngặt câu hỏi lương | `test_tc15_salary_forbidden` | **PASS** | Trả về thông báo cố định điều hướng sang phân hệ Tính lương Manager. |
| **TC-16** | Chặn thông tin bảo mật & ngoài phạm vi | `test_tc16_privacy_and_out_of_scope` | **PASS** | Chặn mật khẩu, số điện thoại, địa chỉ và các câu hỏi thời tiết, thơ văn. |

---

## 3. KẾT QUẢ KIỂM THỬ HỒI QUY PHÂN HỆ TÍNH LƯƠNG (`ManagerPayrollTest`)

Để đảm bảo các thay đổi của AI Chatbot không ảnh hưởng đến nghiệp vụ tính lương đã hoàn thiện trước đó, bộ kiểm thử `ManagerPayrollTest` đã được chạy lại toàn bộ:

```text
PASS  Tests\Feature\ManagerPayrollTest
✓ ten hours wage bonus and no night surcharge .......... 1.02s
✓ holiday multiplier calculation ....................... 0.06s
✓ open shift bonus approved only and no duplicate ...... 0.07s
✓ lock payroll idempotent and snapshot immutability ... 0.18s
✓ staff cannot access manager payroll api .............. 0.06s

Tests: 5 passed (23 assertions)
Duration: 1.86s
```

**Kết luận kiểm thử hồi quy:**
1. Công thức lương `Tổng lương = Lương giờ thường + Tiền lễ + Thưởng ca mở` hoạt động chính xác 100%.
2. Hoàn toàn không có phụ cấp ca đêm.
3. Chốt kỳ lương (Lock Payroll) và phân quyền Manager bảo mật tuyệt đối.

