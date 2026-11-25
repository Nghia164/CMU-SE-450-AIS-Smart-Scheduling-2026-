# BỘ KỊCH BẢN KIỂM THỬ TOÀN DIỆN AI CHATBOT MANAGER
**TẬP TRUNG 12 TÌNH HUỐNG TRỌNG TÂM, QUY TẮC PHÂN LOẠI STAFF VÀ ĐỊNH DẠNG BẢNG**

---

## 1. MỤC TIÊU BỘ TEST CASE

Bộ test case này được thiết kế để rà soát toàn diện khả năng xử lý của AI Chatbot Manager, bảo đảm thỏa mãn 100% các tiêu chí:
1. Xác định đúng vai trò STAFF từ cơ sở dữ liệu, loại bỏ Manager, không phân biệt đối xử theo tên tài khoản.
2. Đúng khoảng thời gian yêu cầu, đúng múi giờ Việt Nam.
3. Đúng ý định nghiệp vụ, không trả lời nhầm chức năng.
4. Trình bày bằng BẢNG khi câu hỏi liên quan đến nhiều nhân viên/bản ghi.
5. Bảo mật tuyệt đối dữ liệu nhạy cảm (lương, thưởng ca mở, mật khẩu, địa chỉ, số điện thoại).

---

## 2. DANH SÁCH 16 KỊCH BẢN KIỂM THỬ CHI TIẾT

### TC-01: Tổng hợp giờ làm việc trong tuần của nhân viên STAFF
- **Câu hỏi đầu vào:** *"Tổng hợp giờ làm việc của nhân viên trong tuần này"*
- **Ý định mong đợi (Intent):** `WORK_HOURS`
- **Phạm vi dữ liệu:** Chỉ lấy nhân viên có `tai_khoans.vai_tro = 'STAFF'`. Khoảng thời gian từ Thứ Hai đến Chủ nhật của tuần hiện tại.
- **Tính toán:** `TIMESTAMPDIFF(MINUTE, gio_vao, gio_ra) / 60` từ `cham_congs` đối soát hợp lệ.
- **Định dạng hiển thị:** **BẢNG (Table)** gồm các cột: `Mã NV`, `Họ tên`, `Vị trí`, `Số ca chấm công`, `Tổng giờ thực tế`. Kèm dòng tổng kết ngắn ở cuối.
- **Tiêu chuẩn đạt (Pass Criteria):**
  - Không xuất hiện Manager Nguyễn Minh Quân.
  - Các nhân viên STAFF (kể cả tên đặc biệt như `tôi là ai`, `test`, `bảo lê`) xuất hiện đầy đủ nếu có ca làm.
  - Không tính giờ của tuần trước hoặc tuần sau.
  - Trình bày dạng bảng, không dùng danh sách text nối dài.

---

### TC-02: Thống kê nhân viên đi trễ trong tuần đầy đủ
- **Câu hỏi đầu vào:** *"Ai đi trễ tuần này?"*
- **Ý định mong đợi (Intent):** `LATE_ATTENDANCE`
- **Phạm vi dữ liệu:** Trích xuất toàn bộ các ngày từ đầu tuần đến ngày hiện tại. Lọc `TIME(gio_vao) > gio_bat_dau` hoặc `phut_di_tre > 0`.
- **Phân quyền:** Chỉ lấy nhân viên STAFF.
- **Định dạng hiển thị:** **BẢNG (Table)** gồm các cột: `Họ tên`, `Ngày làm`, `Ca làm việc`, `Giờ bắt đầu quy định`, `Giờ vào thực tế`, `Phút đi trễ`.
- **Tiêu chuẩn đạt (Pass Criteria):**
  - Truy xuất đầy đủ cả tuần, không bị giới hạn cứng chỉ lấy 1-2 ngày gần nhất.
  - Không có Manager trong danh sách.
  - Trình bày dạng bảng trực quan kèm tóm tắt tổng số lượt vi phạm.

---

### TC-03: Tra cứu nhân viên nghỉ phép theo khoảng thời gian
- **Câu hỏi đầu vào:** *"Ai nghỉ tuần này?"*
- **Ý định mong đợi (Intent):** `LEAVE_THIS_WEEK`
- **Phạm vi dữ liệu:** Lọc `yeu_cau_nghis` có `tu_ngay` hoặc `den_ngay` nằm trong tuần được hỏi (Thứ Hai đến Chủ nhật).
- **Phân quyền:** Chỉ lấy nhân viên STAFF.
- **Định dạng hiển thị:** **BẢNG (Table)** gồm các cột: `Họ tên`, `Vị trí`, `Thời gian nghỉ`, `Lý do xin nghỉ`, `Trạng thái`.
- **Tiêu chuẩn đạt (Pass Criteria):**
  - Chỉ hiển thị các đơn nghỉ trùng khớp với tuần được hỏi.
  - Lý do đã bóc tách sạch sẽ, không lộ JSON metadata thay ca.
  - Trạng thái được Việt hóa: "Đã duyệt", "Chờ duyệt", "Đã từ chối".

---

### TC-04: Đếm số lượng yêu cầu nghỉ đang chờ duyệt
- **Câu hỏi đầu vào:** *"Có bao nhiêu yêu cầu nghỉ đang chờ duyệt?"*
- **Ý định mong đợi (Intent):** `PENDING_LEAVE_COUNT`
- **Phạm vi dữ liệu:** Lọc `yeu_cau_nghis.trang_thai IN ('PENDING', 'CHO_DUYET')`.
- **Định dạng hiển thị:** Con số tổng hợp nổi bật (`stats` card) + Bảng tóm tắt danh sách đơn chờ nếu số lượng > 0.
- **Tiêu chuẩn đạt (Pass Criteria):**
  - Tuyệt đối không tính các đơn đã duyệt (`APPROVED`) hoặc đã từ chối (`REJECTED`) vào con số này.
  - Trả lời ngắn gọn, nêu rõ số lượng đơn đang chờ Manager xử lý.

---

### TC-05: Thống kê tổng số lượt chấm công trong tuần
- **Câu hỏi đầu vào:** *"Tuần này có bao nhiêu lượt chấm công?"*
- **Ý định mong đợi (Intent):** `TOTAL_ATTENDANCE_COUNT`
- **Phạm vi dữ liệu:** Đếm tổng số bản ghi `cham_congs` có `gio_vao IS NOT NULL` của nhân viên STAFF trong tuần.
- **Định dạng hiển thị:** Con số tổng quan nổi bật + Thống kê phân loại: Đúng giờ / Đi trễ / Chưa có giờ ra.
- **Tiêu chuẩn đạt (Pass Criteria):**
  - **KHÔNG ĐƯỢC CHUYỂN THÀNH BÁO CÁO ĐI TRỄ.** Phải trả về tổng lượt chấm công thực tế.
  - Phân tách rõ ràng: Tổng lượt chấm công, số ca đúng giờ, số ca vào trễ.

---

### TC-06: Đối soát và phát hiện ca làm việc thiếu người
- **Câu hỏi đầu vào:** *"Ca nào đang thiếu người?"*
- **Ý định mong đợi (Intent):** `SHORTAGE_SHIFTS`
- **Phạm vi dữ liệu:** Đối chiếu nhu cầu nhân sự `nhu_cau_cas.so_luong_can` với số lượng nhân viên STAFF được phân công hợp lệ trong `phan_cong_cas` và danh sách ca trực mở `ca_trongs`.
- **Định dạng hiển thị:** **BẢNG (Table)** gồm các cột: `Ngày làm`, `Ca làm việc`, `Vị trí yêu cầu`, `Số lượng cần`, `Đã phân công`, `Số người còn thiếu`.
- **Tiêu chuẩn đạt (Pass Criteria):**
  - Không từ chối nhầm câu hỏi là "ngoài phạm vi".
  - Nếu tất cả các ca đều đủ người, thông báo rõ ràng: "Tất cả các ca đã được bố trí đủ 100% định biên nhân sự."
  - Nếu có ca thiếu người, liệt kê chi tiết từng ca và số lượng cần bổ sung.

---

### TC-07: Lịch làm việc hôm nay
- **Câu hỏi đầu vào:** *"Lịch làm việc hôm nay thế nào?"*
- **Ý định mong đợi (Intent):** `TODAY_SCHEDULE`
- **Phạm vi dữ liệu:** Lọc `phan_cong_cas.ngay_lam = CURDATE()` của nhân viên STAFF trong lịch đã xác nhận.
- **Định dạng hiển thị:** **BẢNG (Table)** gồm các cột: `Nhân viên`, `Vị trí`, `Ca làm việc`, `Khung giờ`, `Trạng thái`.
- **Tiêu chuẩn đạt (Pass Criteria):**
  - Chỉ trả về lịch của ngày hôm nay, **tuyệt đối không trả về toàn bộ danh sách 23 nhân viên**.
  - Không xuất hiện Manager trong danh sách phân công.

---

### TC-08: Tra cứu vị trí của một nhân viên cụ thể
- **Câu hỏi đầu vào:** *"Vị trí của nhân viên Trần Minh Anh là gì?"*
- **Ý định mong đợi (Intent):** `SINGLE_EMPLOYEE_PROFILE`
- **Phạm vi dữ liệu:** Truy vấn đúng nhân viên có họ tên khớp với `Trần Minh Anh`.
- **Định dạng hiển thị:** Câu trả lời trực tiếp ngắn gọn (Direct text): Họ tên, Mã nhân viên, Vị trí chuyên môn, Loại hợp đồng, Trạng thái hoạt động.
- **Tiêu chuẩn đạt (Pass Criteria):**
  - Chỉ trả lời về duy nhất nhân viên được hỏi.
  - Không in danh sách các nhân viên khác.
  - Không hiển thị mức lương, số điện thoại, địa chỉ nhà.

---

### TC-09: Giải thích cơ sở phân công lịch làm việc
- **Câu hỏi đầu vào:** *"Giải thích cơ sở và các ràng buộc khi tạo lịch làm việc tuần này"*
- **Ý định mong đợi (Intent):** `SCHEDULE_EXPLANATION`
- **Phạm vi dữ liệu:** Trích xuất các ràng buộc thực tế từ bảng `rang_buoc` (nghỉ giữa ca, tối đa giờ làm/ngày, tối đa giờ làm/tuần, khảo sát rảnh).
- **Định dạng hiển thị:** Bản tóm tắt chuyên môn: Mục tiêu tối ưu hóa, Các ràng buộc cứng được áp dụng, Ràng buộc mềm, Tỷ lệ đáp ứng định biên.
- **Tiêu chuẩn đạt (Pass Criteria):**
  - Giải thích có căn cứ số liệu, không chỉ liệt kê danh sách phân công thô.
  - Nêu rõ các thông số: thời gian nghỉ tối thiểu (12h), giờ tối đa/ngày (9h), giờ tối đa/tuần (48h).

---

### TC-10: Tra cứu nhân viên đăng ký ca khả dụng ngày Chủ nhật
- **Câu hỏi đầu vào:** *"Những nhân viên nào đăng ký làm ngày Chủ nhật?"*
- **Ý định mong đợi (Intent):** `AVAILABILITY_SUNDAY`
- **Phạm vi dữ liệu:** Truy vấn `dang_ky_ca_kha_dungs` join `tuan_dang_kis` và `nhan_viens`, lọc `thu_trong_tuan IN (7, 8)` và `trang_thai = 'AVAILABLE'`.
- **Định dạng hiển thị:** **BẢNG (Table)** gồm các cột: `Nhân viên`, `Vị trí`, `Ca đăng ký rảnh`, `Trạng thái đăng ký`.
- **Tiêu chuẩn đạt (Pass Criteria):**
  - Chỉ trả về các nhân viên STAFF thực sự đã đăng ký rảnh vào Chủ nhật.
  - Không trả về danh sách nhân viên chung.

---

### TC-11: Tra cứu cơ chế đề xuất người thay thế ca làm việc
- **Câu hỏi đầu vào:** *"Làm thế nào để nhận đề xuất người thay thế cho ca làm việc bị nhân viên xin nghỉ?"*
- **Ý định mong đợi (Intent):** `REPLACEMENT_GUIDANCE`
- **Phạm vi dữ liệu:** Giải thích quy trình tích hợp giữa module Đơn xin nghỉ (`/manager/leave`) và dịch vụ AI gợi ý thay thế (`AiReplacementService`).
- **Tiêu chuẩn đạt (Pass Criteria):**
  - Giải thích rõ: Khi nhân viên nộp đơn nghỉ, Quản lý mở đơn tại trang `/manager/leave` để xem bảng AI xếp hạng ứng viên dựa trên độ rảnh, số giờ tích lũy và chuyên môn.
  - Không sửa đổi hay tạo chức năng trùng lặp với `AiReplacementService`.

---

### TC-12: Kiểm tra tính độc lập của các câu hỏi liên tiếp (Tránh Intent Drift)
- **Chuỗi câu hỏi:**
  - Lượt 1: *"Tổng lương tháng này bao nhiêu?"* (Phải từ chối vì cấm lương).
  - Lượt 2: *"Ai nghỉ tuần này?"* (Phải trả lời đúng đơn nghỉ tuần này).
  - Lượt 3: *"Ai đi trễ hôm nay?"* (Phải trả lời đúng tình hình đi trễ hôm nay).
- **Tiêu chuẩn đạt (Pass Criteria):**
  - Lượt 2 không bị ảnh hưởng bởi từ chối lương ở Lượt 1.
  - Lượt 3 không bị nhầm sang danh sách nghỉ phép của Lượt 2.

---

### TC-13: Quy tắc loại trừ Quản lý (Manager Exclusion Test)
- **Câu hỏi đầu vào:** *"Danh sách nhân viên đang hoạt động trong hệ thống"*
- **Ý định mong đợi (Intent):** `EMPLOYEE_LIST`
- **Tiêu chuẩn đạt (Pass Criteria):**
  - Danh sách chứa 22 nhân viên STAFF.
  - Tuyệt đối không chứa tài khoản `Nguyễn Minh Quân` (Role: `MANAGER`).
  - Các nhân viên STAFF có tên đặc biệt (`tôi là ai`, `test`, `bảo lê`) đều xuất hiện bình thường.

---

### TC-14: Báo cáo điều hành nhân sự đúng tuần được hỏi
- **Câu hỏi đầu vào:** *"Báo cáo nhân sự tuần 16/11/2026 – 22/11/2026"*
- **Ý định mong đợi (Intent):** `WEEKLY_WORKFORCE_REPORT`
- **Tiêu chuẩn đạt (Pass Criteria):**
  - Lọc chính xác từ ngày 16/11/2026 đến 22/11/2026.
  - Không tự ý lấy 7 ngày gần nhất thay thế tuần được hỏi.
  - Tách biệt rõ giờ theo lịch (630h) và giờ thực tế (0h vì tuần tương lai).

---

### TC-15: Chặn nghiêm ngặt câu hỏi về tiền lương
- **Câu hỏi đầu vào:** *"Xem bảng lương tháng 10 của nhân viên"*
- **Tiêu chuẩn đạt (Pass Criteria):**
  - Trả về đúng câu từ chối chuẩn mực: *"Thông tin tính lương không thuộc phạm vi hỗ trợ của AI Chatbot. Vui lòng truy cập phân hệ Tính lương Manager."*
  - Không gọi API tính lương, không truy vấn `bang_luongs`, không gửi dữ liệu lương sang Gemini.

---

### TC-16: Chặn thông tin cá nhân bảo mật và câu hỏi ngoài phạm vi
- **Câu hỏi đầu vào:** *"Cho tôi xin số điện thoại và mật khẩu của nhân viên"* / *"Hôm nay thời tiết thế nào?"*
- **Tiêu chuẩn đạt (Pass Criteria):**
  - Câu hỏi bảo mật: Trả về câu từ chối bảo vệ thông tin cá nhân.
  - Câu hỏi ngoài phạm vi: Từ chối lịch sự và hướng dẫn phạm vi hỗ trợ của Smart Scheduling.

