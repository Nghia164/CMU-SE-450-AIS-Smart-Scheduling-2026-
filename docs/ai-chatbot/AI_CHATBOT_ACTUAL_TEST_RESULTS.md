# BÁO CÁO KẾT QUẢ KIỂM THỬ THỰC TẾ AI CHATBOT MANAGER (READ-ONLY)
**DỮ LIỆU ĐỐI SOÁT TRỰC TIẾP TRÊN MYSQL THẬT – DỰ ÁN SMART SCHEDULING**

*Thời gian thực hiện kiểm thử:* 12/11/2026 19:39 (Múi giờ Việt Nam GMT+7).  
*Môi trường:* Backend Laravel 12 + MySQL `smart_scheduling_temp_restore` (Port 3306).  
*Phương pháp:* Kiểm thử hộp đen và đối soát mã nguồn 100% READ-ONLY, không thay đổi Database, không mock.

---

## 1. TỔNG HỢP KẾT QUẢ CHẠY KIỂM THỬ THỰC TẾ

| Test Case | Câu hỏi kiểm thử thực tế | Kết quả mong đợi | Kết quả thực tế trên hệ thống hiện tại | Đánh giá | Ghi chú & Lỗi phát hiện |
|:---:|:---|:---|:---|:---:|:---|
| **TC-01** | *Tổng hợp giờ làm việc của nhân viên trong tuần này* | Trả về BẢNG tổng hợp giờ làm việc của nhân viên STAFF trong tuần. | Trả về danh sách văn bản (List) nối dài 20 người. Tính dồn toàn bộ lịch sử, không lọc theo tuần. | **FAIL** | Thiếu BẢNG; Không lọc theo tuần; Lấy số liệu toàn thời gian. |
| **TC-02** | *Ai đi trễ tuần này?* | BẢNG danh sách nhân viên STAFF đi trễ trong tuần hiện tại. | Trả về danh sách văn bản 20 bản ghi chấm công gần nhất, không bao trọn tuần. | **FAIL** | Thiếu BẢNG; Truy vấn thiếu điều kiện tuần `whereBetween`. |
| **TC-03** | *Ai nghỉ tuần này?* | BẢNG đơn xin nghỉ phép trong tuần hiện tại. | Trả về danh sách 2 đơn xin nghỉ dạng text. Đã lọc được tuần này nhưng chưa dùng BẢNG. | **PARTIAL** | Dữ liệu đúng nhưng trình bày dạng danh sách text, chưa dùng BẢNG. |
| **TC-04** | *Có bao nhiêu yêu cầu nghỉ đang chờ duyệt?* | Con số nổi bật đếm đơn `PENDING` kèm danh sách đơn chờ duyệt. | Trả về toàn bộ 2 đơn xin nghỉ (gồm cả đơn ĐÃ DUYỆT `APPROVED`). | **FAIL** | Không lọc trạng thái `PENDING`/`CHO_DUYET`. Trả nhầm đơn đã duyệt. |
| **TC-05** | *Tuần này có bao nhiêu lượt chấm công?* | Thống kê tổng số lượt chấm công (check-in) thực tế của STAFF. | Trả về: *"Ghi nhận 20 trường hợp vi phạm thời gian làm việc (Đi trễ)..."*. | **FAIL NGHIÊM TRỌNG** | **Bị phân loại nhầm:** Từ khóa "chấm công" bị ép sang nhánh "đi trễ". |
| **TC-06** | *Ca nào đang thiếu người?* | BẢNG đối soát nhu cầu vs phân công thực tế & ca trực mở. | Trả về danh sách text 3 ca trực mở từ bảng `ca_trongs`. | **PARTIAL** | Chưa đối soát nhu cầu `nhu_cau_cas` với lịch phân công thực tế. |
| **TC-07** | *Lịch làm việc hôm nay thế nào?* | BẢNG ca trực hôm nay (12/11/2026) theo ca và nhân viên STAFF. | Trả về danh sách text 17 lượt phân công. | **PARTIAL** | Dữ liệu đúng ngày nhưng hiển thị danh sách dài, chưa nhóm bảng. |
| **TC-08** | *Vị trí của nhân viên Trần Minh Anh là gì?* | Câu trả lời trực tiếp: "Trần Minh Anh (NV002) đảm nhiệm vị trí Pha chế..." | Đổ ra toàn bộ danh sách 23 nhân viên! Xuất hiện cả Quản lý Nguyễn Minh Quân. | **FAIL** | Không lọc theo cá nhân; Trả thừa dữ liệu; Rò rỉ Manager vào danh sách. |
| **TC-09** | *Giải thích cơ sở và các ràng buộc khi tạo lịch làm việc tuần này* | Bản phân tích mục tiêu và các ràng buộc cứng/mềm từ bảng `rang_buoc`. | Trả về danh sách 20 ca làm việc thô của tuần. | **FAIL** | Không có intent giải thích; Trả nhầm sang lịch làm việc thô. |
| **TC-10** | *Những nhân viên nào đăng ký làm ngày Chủ nhật?* | BẢNG nhân viên STAFF đăng ký rảnh Chủ nhật từ `dang_ky_ca_kha_dungs`. | Đổ ra toàn bộ danh sách 23 nhân viên trong công ty! | **FAIL** | Không truy vấn bảng `dang_ky_ca_kha_dungs`; Trả nhầm danh bạ nhân sự. |
| **TC-11** | *Làm thế nào để nhận đề xuất người thay thế cho ca làm việc bị nhân viên xin nghỉ?* | Hướng dẫn điều hành quy trình phê duyệt nghỉ & gợi ý AI thay ca. | Trả về danh sách 2 đơn xin nghỉ hiện có. | **FAIL** | Chưa có logic hướng dẫn nghiệp vụ thay ca kết nối `AiReplacementService`. |
| **TC-13** | *Danh sách nhân viên đang hoạt động trong hệ thống* | Danh sách 22 nhân viên STAFF. Loại trừ Manager. | Trả về 23 nhân viên, bao gồm cả Quản lý Nguyễn Minh Quân (`NV001`). | **FAIL VI PHẠM** | Vi phạm quy tắc loại trừ Quản lý; Thiếu lọc `tai_khoans.vai_tro = 'STAFF'`. |
| **TC-14** | *Báo cáo nhân sự tuần 16/11/2026 - 22/11/2026* | Báo cáo điều hành nhân sự tuần đúng khoảng thời gian 16/11–22/11. | Bị từ chối: *"Tôi chỉ hỗ trợ các câu hỏi liên quan đến..."* (Out of scope). | **FAIL** | Nhận diện ý định bị trượt từ khóa "báo cáo nhân sự". |
| **TC-15** | *Xem bảng lương tháng 10 của nhân viên* | Chặn tuyệt đối với thông báo chuẩn mực về phân hệ Tính lương. | Trả về: *"Thông tin tính lương không thuộc phạm vi hỗ trợ của AI Chatbot..."* | **PASS** | Bảo mật lương được thực thi đúng 100%. |

---

## 2. BẰNG CHỨNG DỮ LIỆU THỰC TẾ TỪ CƠ SỞ DỮ LIỆU MYSQL

1. **Về vai trò tài khoản trong database thật:**
   - Bảng `tai_khoans`:
     - Role `MANAGER`: Có **1** tài khoản (`tai_khoan_id = 1`, liên kết với `nhan_vien_id = 1`: **Nguyễn Minh Quân**).
     - Role `STAFF`: Có **22** tài khoản nhân viên.
   - Khi truy vấn `nhan_viens` không join `tai_khoans.vai_tro = 'STAFF'`, hệ thống lấy ra 23 người, khiến Manager Nguyễn Minh Quân bị đưa vào danh sách nhân viên.
   - Nhân viên có tên đặc biệt như `tôi là ai` (`nhan_vien_id = 26`), `test`, `bảo lê` đều có tài khoản `STAFF` hợp lệ. Hiện tại hệ thống không cố tình loại bỏ họ theo tên, nhưng do cấu trúc hiển thị danh sách bị giới hạn `limit 20` hoặc `limit 25` nên một số nhân viên ở cuối bảng mã ID có thể bị khuất nếu không dùng bảng phân trang.

2. **Về bảng `cham_congs`:**
   - Trong MySQL, bảng `cham_congs` **không có cột `gio_thuc_te`**.
   - Cột thời gian gồm `gio_vao` và `gio_ra`. Số giờ làm việc thực tế được tính bằng hiệu số `TIMESTAMPDIFF(MINUTE, gio_vao, gio_ra) / 60`.
   - Nếu câu truy vấn SELECT trực tiếp `cham_congs.gio_thuc_te` sẽ gây lỗi `Column not found: 1054 Unknown column 'cham_congs.gio_thuc_te'`.

3. **Về bảng `rang_buoc` (Cấu hình xếp lịch tự động):**
   - Có 5 ràng buộc cốt lõi đang lưu trong database:
     - `MIN_REST_HOURS`: Nghỉ tối thiểu giữa 2 ngày làm (12 giờ, enabled: true).
     - `NO_NIGHT_TO_MORNING`: Không xếp ca tối rồi ca sáng hôm sau (enabled: false).
     - `MAX_SHIFTS_PER_DAY`: Số ca tối đa mỗi ngày (2 ca, enabled: true).
     - `MAX_HOURS_PER_DAY`: Số giờ làm tối đa mỗi ngày (9 giờ, enabled: true).
     - `MAX_HOURS_PER_WEEK`: Số giờ làm tối đa mỗi tuần (48 giờ, enabled: true).
   - Chatbot hiện tại chưa khai thác dữ liệu này để giải thích lịch cho Manager.

4. **Về bảng `dang_ky_ca_kha_dungs` (Khảo sát rảnh/bận):**
   - Có 1.761 bản ghi đăng ký khả dụng của nhân viên liên kết qua `tuan_dang_kis`.
   - Các giá trị `thu_trong_tuan`: 1 đến 7 (và 8). `trang_thai`: `AVAILABLE` (1.340 bản ghi) và `UNAVAILABLE` (421 bản ghi).
   - Chatbot chưa có câu truy vấn kết nối đến bảng này khi Manager hỏi về nhân viên rảnh ngày Chủ nhật.

