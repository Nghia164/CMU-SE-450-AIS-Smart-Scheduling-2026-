# BÁO CÁO PHÂN TÍCH LỖI VÀ NGUYÊN NHÂN GỐC RỄ (DEFECT REPORT & ROOT CAUSE ANALYSIS)
**AI CHATBOT MANAGER – SMART SCHEDULING SYSTEM**

---

## 1. TỔNG QUAN PHÂN LOẠI LỖI THEO KIẾN TRÚC

Qua rà soát toàn diện mã nguồn Backend (`AiChatbotService.php`, `ChatbotController.php`), Frontend (`MessageBlock.jsx`, `AssistantPage.jsx`) và dữ liệu MySQL thật, toàn bộ các sai lệch được quy về **6 nhóm nguyên nhân gốc rễ (Root Causes)** dưới đây:

```mermaid
flowchart TD
    subgraph Kiến trúc Chatbot hiện tại
        A[Câu hỏi của Manager] --> B[AiChatbotService::handleQuestion]
        B --> C{Bộ lọc Ý định Keyword Based}
        C -->|Nhầm Intent| D1[Lỗi 1: Phân loại ý định sai]
        C -->|Truy vấn thiếu STAFF| D2[Lỗi 2: Rò rỉ Manager vào báo cáo]
        C -->|Truy vấn thiếu Tuần/Ngày| D3[Lỗi 3: Không đúng phạm vi thời gian]
        C -->|Truy vấn thiếu Status| D4[Lỗi 4: Lẫn lộn Chờ duyệt vs Đã duyệt]
        C -->|Format thô| D5[Lỗi 5: Trình bày Text dài thay vì Bảng]
        C -->|Sai Schema DB| D6[Lỗi 6: Query column gio_thuc_te không tồn tại]
    end
```

---

## 2. PHÂN TÍCH CHI TIẾT TỪNG LỖI VÀ NGUYÊN NHÂN GỐC RỄ

### DEF-01: Rò rỉ tài khoản Manager vào thống kê nhân viên
- **Hiện tượng:** Khi hỏi danh sách nhân viên, vị trí nhân sự hoặc xem báo cáo, tài khoản `Nguyễn Minh Quân` (`NV001`) luôn xuất hiện.
- **Vị trí mã nguồn:** `Be_tao_lich/app/Services/AiChatbotService.php` (tại các chủ đề `EMPLOYEES`, `SCHEDULE`, `WORK_HOURS`, `ATTENDANCE`).
- **Nguyên nhân gốc rễ:**
  - Các hàm truy vấn hiện tại chỉ gọi `NhanVien::query()` hoặc join trực tiếp `nhan_viens` mà **hoàn toàn không join bảng `tai_khoans`** để kiểm tra vai trò `tai_khoans.vai_tro = 'STAFF'`.
  - Trong MySQL, `nhan_viens` chứa cả hồ sơ của Quản lý (`tai_khoan_id = 1` có vai trò `MANAGER`). Do không lọc vai trò, Quản lý nghiễm nhiên bị xem là một nhân viên phục vụ/pha chế trong báo cáo.
- **Mức độ nghiêm trọng:** **CAO (Vi phạm quy tắc phân quyền nghiệp vụ)**.

---

### DEF-02: Phân loại nhầm ý định "Chấm công" thành báo cáo "Đi trễ"
- **Hiện tượng:** Khi Manager hỏi *"Tuần này có bao nhiêu lượt chấm công?"*, chatbot lại trả về *"Ghi nhận 20 trường hợp vi phạm thời gian làm việc (Đi trễ)..."*.
- **Vị trí mã nguồn:** `AiChatbotService.php` (dòng 406–437).
- **Nguyên nhân gốc rễ:**
  - Nhóm `ATTENDANCE` gộp chung cả từ khóa `chấm công` và `trễ`.
  - Trong nhánh `else` của điều kiện lọc (dòng 433–436), code áp đặt mặc định:
    `$query->whereNotNull('cham_congs.gio_vao')->whereRaw('TIME(cham_congs.gio_vao) > ca_maus.gio_bat_dau');`
  - Do đó, mọi câu hỏi chứa chữ "chấm công" mà không có chữ "thiếu giờ ra" đều tự động bị ép thành điều kiện lọc "đi trễ"!
- **Mức độ nghiêm trọng:** **CAO (Sai lệch hoàn toàn bản chất câu hỏi)**.

---

### DEF-03: Không lọc theo khoảng thời gian tuần được hỏi
- **Hiện tượng:**
  - Hỏi *"Tổng hợp giờ làm việc của nhân viên trong tuần này"*: Trả về tổng giờ làm tích lũy từ trước đến nay của nhân viên, không lọc theo tuần.
  - Hỏi *"Ai đi trễ tuần này?"*: Chỉ lấy 20 bản ghi chấm công gần nhất (`limit 20`), thường chỉ rơi vào 1-2 ngày gần nhất thay vì cả tuần.
- **Vị trí mã nguồn:**
  - `WORK_HOURS`: Dòng 549–562, câu lệnh SQL `DB::table('cham_congs')` hoàn toàn không có mệnh đề `WHERE phan_cong_cas.ngay_lam BETWEEN ...`.
  - `ATTENDANCE`: Dòng 413–438, câu lệnh SQL hoàn toàn không có mệnh đề `whereBetween` ngày trong tuần.
- **Nguyên nhân gốc rễ:** Thiếu bộ phân giải thời gian (`resolveRequestedWeek`) cho các intent con. Các intent này chỉ truy vấn chung chung và `limit 20`.
- **Mức độ nghiêm trọng:** **CAO (Dữ liệu sai mốc thời gian)**.

---

### DEF-04: Lẫn lộn trạng thái đơn xin nghỉ phép (Chờ duyệt vs Đã duyệt)
- **Hiện tượng:** Khi Manager hỏi *"Có bao nhiêu yêu cầu nghỉ đang chờ duyệt?"*, chatbot trả về cả các đơn đã được phê duyệt hợp lệ trong tuần.
- **Vị trí mã nguồn:** `AiChatbotService.php` (dòng 368–385).
- **Nguyên nhân gốc rễ:**
  - Câu truy vấn `YeuCauNghi::query()` không kiểm tra xem câu hỏi có chứa từ khóa "chờ duyệt", "pending" hay không.
  - Code chỉ lọc ngày theo tuần rồi lấy toàn bộ trạng thái (`APPROVED`, `REJECTED`, `PENDING`), khiến số lượng đơn chờ duyệt bị báo cáo sai.
- **Mức độ nghiêm trọng:** **TRUNG BÌNH (Sai lệch thông tin điều hành)**.

---

### DEF-05: Thiếu các Intent nghiệp vụ quan trọng (Availability, Schedule Explanation, Single Employee)
- **Hiện tượng:**
  - Hỏi *"Những nhân viên nào đăng ký làm ngày Chủ nhật?"*: Đổ ra toàn bộ 23 nhân viên công ty.
  - Hỏi *"Giải thích cơ sở và các ràng buộc khi tạo lịch làm việc tuần này"*: Đổ ra danh sách ca làm việc thô hoặc từ chối.
  - Hỏi *"Vị trí của nhân viên Trần Minh Anh là gì?"*: Đổ ra toàn bộ danh sách 23 nhân viên.
- **Vị trí mã nguồn:** `AiChatbotService.php` (hàm `queryBusinessDataByTopic`).
- **Nguyên nhân gốc rễ:**
  - Thiếu hoàn toàn logic nhận diện intent `AVAILABILITY` để truy vấn bảng `dang_ky_ca_kha_dungs`.
  - Thiếu logic nhận diện intent `SCHEDULE_EXPLANATION` để đọc bảng cấu hình `rang_buoc`.
  - Trong intent `EMPLOYEES`, không có cơ chế bóc tách tên nhân viên cụ thể từ câu hỏi (Entity Extraction), dẫn đến việc luôn trả về danh bạ toàn bộ nhân viên.
- **Mức độ nghiêm trọng:** **CAO (Thiếu hụt tính năng theo Proposal)**.

---

### DEF-06: Trình bày dạng danh sách văn bản dài thay vì BẢNG (Table)
- **Hiện tượng:** Toàn bộ các kết quả trả về nhiều nhân viên (giờ làm, đi trễ, nghỉ phép, phân công, danh sách nhân viên) đều dùng `block.type = 'list'` với các đoạn text dài nối đuôi nhau, gây khó đọc và không thể so sánh số liệu.
- **Vị trí mã nguồn:** `AiChatbotService.php` (hàm `formatDatabaseResponse`), `MessageBlock.jsx`.
- **Nguyên nhân gốc rễ:**
  - Backend tạo cấu trúc `blocks[] = ['type' => 'list', 'items' => $items]` cho hầu hết các case.
  - Vi phạm trực tiếp Quy tắc 3.2: *"Khi câu hỏi liên quan đến nhiều nhân viên hoặc nhiều bản ghi, ưu tiên trình bày bằng BẢNG thay vì danh sách văn bản dài."*
- **Mức độ nghiêm trọng:** **TRUNG BÌNH (Trải nghiệm người dùng kém)**.

---

### DEF-07: Lỗi truy vấn cột không tồn tại `cham_congs.gio_thuc_te`
- **Hiện tượng:** Khi viết query tính giờ làm từ bảng `cham_congs`, nếu gọi cột `gio_thuc_te` sẽ bị ném lỗi SQL Exception `Unknown column 'cham_congs.gio_thuc_te'`.
- **Vị trí mã nguồn:** MySQL schema của bảng `cham_congs`.
- **Nguyên nhân gốc rễ:**
  - Bảng `cham_congs` chỉ lưu `gio_vao` và `gio_ra`. Thời gian làm thực tế phải được tính toán động qua biểu thức SQL:
    `ROUND(TIMESTAMPDIFF(MINUTE, cham_congs.gio_vao, cham_congs.gio_ra) / 60, 1)`.
- **Mức độ nghiêm trọng:** **CAO (Gây sập API nếu viết query sai)**.

