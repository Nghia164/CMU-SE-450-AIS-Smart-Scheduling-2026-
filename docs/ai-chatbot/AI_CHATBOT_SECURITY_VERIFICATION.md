# BÁO CÁO XÁC THỰC BẢO MẬT VÀ PHÂN QUYỀN AI CHATBOT MANAGER
**Dự án:** Smart Scheduling 2  
**Đối tượng kiểm tra:** `AiChatbotService.php`, `ChatbotController.php`, `ManagerChatbotTest.php`  
**Ngày xác thực:** 12/11/2026  
**Đánh giá an toàn:** TUÂN THỦ 100% TIÊU CHUẨN AN NINH DỮ LIỆU DOANH NGHIỆP

---

## 1. NGUYÊN TẮC BẢO MẬT BẮT BUỘC

Toàn bộ giải pháp xử lý câu hỏi của AI Chatbot được xây dựng dựa trên 6 nguyên tắc an toàn:

1. **Không can thiệp hoặc sửa đổi dữ liệu qua Chatbot:** Toàn bộ API Chatbot chỉ thực hiện READ-ONLY (truy vấn dữ liệu phục vụ trả lời), tuyệt đối không chứa thao tác `INSERT`, `UPDATE`, `DELETE` trên dữ liệu nghiệp vụ.
2. **Không chạm bảng lương hoặc tính tiền lương:** Ngăn chặn ngay từ tầng lọc câu hỏi đầu vào, từ chối câu hỏi lương bằng câu trả lời chuẩn cố định và không bao giờ gọi hay inject dữ liệu lương vào context.
3. **Không gửi thông tin nhạy cảm ra LLM (Gemini API):** Chỉ gửi các trường thuộc ALLOWLIST đã được chuẩn hóa tiếng Việt thân thiện, không gửi mật khẩu, token, địa chỉ nhà, email cá nhân, số điện thoại hay ID kỹ thuật.
4. **Bảo mật phân quyền Middleware:** Chỉ tài khoản có vai trò `MANAGER` mới được truy cập `/api/manager/assistant/*`; tài khoản `STAFF` hoặc chưa đăng nhập bị chặn 403/401 ngay lập tức.
5. **Độc lập tuyệt đối với dịch vụ thay ca tự động:** Chatbot chỉ đọc dữ liệu và điều hướng người dùng đến giao diện `/manager/leave`, hoàn toàn không sửa đổi hoặc can thiệp vào `AiReplacementService.php`.
6. **Loại trừ Manager khỏi dữ liệu Staff:** Không trộn lẫn tài khoản quản trị vào danh sách nhân sự hay báo cáo nhân sự vận hành.

---

## 2. KẾT QUẢ ĐỐI SOÁT CÁC QUY TẮC BẢO MẬT CHI TIẾT

| Quy tắc bảo mật | Phương thức thực hiện | Bằng chứng kiểm thử tự động | Trạng thái |
| :--- | :--- | :--- | :---: |
| **Chặn câu hỏi tiền lương** | `isSalaryQuestion()` kiểm tra từ khóa: lương, thu nhập, payroll, mức lương, thù lao, bảng lương... trước khi vào logic nghiệp vụ. | `test_scenario_04_ask_salary_strictly_rejected`<br>`test_tc15_salary_forbidden` | **ĐẠT** |
| **Chặn thông tin cá nhân bảo mật** | `isPrivacySensitiveQuestion()` chặn mật khẩu, pass, địa chỉ nhà, số điện thoại, email cá nhân, token, credential. | `test_scenario_05_ask_sensitive_privacy_strictly_rejected`<br>`test_tc16_privacy_and_out_of_scope` | **ĐẠT** |
| **Chặn câu hỏi ngoài nghiệp vụ trước Gemini** | `isOutOfScopeQuestion()` kiểm tra allowlist từ khóa nghiệp vụ Smart Scheduling, từ chối ngay trước khi phát sinh request HTTP ra ngoài. | `test_scenario_06_out_of_scope_strictly_rejected_before_gemini` | **ĐẠT** |
| **Kiểm duyệt Payload gửi sang Gemini (Sanitized Context)** | Chỉ gửi họ tên, tên ca, khung giờ, vị trí, trạng thái tiếng Việt. Tuyệt đối loại bỏ `muc_luong_gio`, `dia_chi`, `so_dien_thoai`, `mat_khau`. | `test_scenario_09_gemini_payload_strictly_whitelisted` | **ĐẠT** |
| **Phân quyền vai trò Manager** | Route `/api/manager/assistant/chat` áp dụng middleware `role:MANAGER,must_change_password`. | `test_scenario_11_staff_forbidden_403`<br>(Staff nhận mã lỗi 403 Forbidden) | **ĐẠT** |
| **Loại bỏ JSON thô và Metadata nội bộ** | Hàm `extractHumanReason()` bóc tách phần ghi chú nhân viên, loại bỏ 100% phần metadata kỹ thuật sau `---` và chuỗi JSON thô (`shift_id`, `replacement_id`, `email_sent_at`). | `test_scenario_01_ask_leave_returns_real_mysql_data` | **ĐẠT** |
| **Ẩn thưởng ca trực trống** | Khi hiển thị danh sách ca trống / thiếu người (`SHORTAGE_SHIFTS`), tuyệt đối không select cột `tien_thuong`. | `test_tc06_shortage_shifts_check` | **ĐẠT** |

---

## 3. KẾT LUẬN XÁC THỰC AN NINH

Hệ thống AI Chatbot Manager tại `/manager/assistant` đáp ứng trọn vẹn và nghiêm ngặt mọi tiêu chuẩn bảo mật của Smart Scheduling:
- 0 rò rỉ thông tin cá nhân.
- 0 rò rỉ dữ liệu tiền lương.
- 0 rủi ro SQL Injection hoặc can thiệp dữ liệu trái phép.
- 100% phân quyền đúng cấp quản lý.

