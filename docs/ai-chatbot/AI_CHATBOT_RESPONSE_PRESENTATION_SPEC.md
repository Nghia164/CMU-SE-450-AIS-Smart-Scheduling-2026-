# QUY CHUẨN ĐỊNH DẠNG VÀ TRÌNH BÀY CÂU TRẢ LỜI AI CHATBOT MANAGER
**RESPONSE PRESENTATION SPECIFICATION – SMART SCHEDULING SYSTEM**

---

## 1. NGUYÊN TẮC THIẾT KẾ CÂU TRẢ LỜI

Tuân thủ nghiêm ngặt **Mục 3 – Quy tắc trả lời của AI** trong yêu cầu:
1. **Ngắn gọn, đúng trọng tâm:** Trả lời trực tiếp ngay câu đầu tiên. Không lặp lại câu hỏi. Không giải thích thừa.
2. **Ưu tiên sử dụng BẢNG (Table):** Mọi câu hỏi liên quan đến nhiều nhân viên hoặc nhiều bản ghi bắt buộc phải trình bày bằng bảng có cấu trúc rõ ràng.
3. **Phân cấp thông tin:** Đoạn mở đầu ngắn $\rightarrow$ Khối Bảng / Thẻ số / Biểu đồ $\rightarrow$ Đoạn tổng kết 1 câu ngắn gọn.
4. **Không làm vỡ giao diện:** Bảng được bọc trong container có thanh cuộn ngang độc lập (`overflow-x-auto`), viền mờ nhã nhặn, dòng xen kẽ dễ đọc. Không làm ảnh hưởng đến thanh cuộn dọc của khung hội thoại.

---

## 2. QUY CHUẨN THEO TỪNG LOẠI CÂU HỎI

### 2.1. Câu hỏi về một nhân viên cụ thể (Single Employee)
- **Quy tắc:** Trả lời trực tiếp bằng một câu ngắn gọn hoặc 1 thẻ thông tin nhỏ. Tuyệt đối không in danh sách toàn bộ nhân viên.
- **Mẫu hiển thị:**
  > Nhân viên **Trần Minh Anh** (Mã: **NV002**) hiện đảm nhiệm vị trí **Pha chế**, hợp đồng **Toàn thời gian**, trạng thái **Đang hoạt động**.

---

### 2.2. Câu hỏi về nhiều nhân viên (Multi-Employee Table)
- **Quy tắc:** Bắt buộc trình bày bằng BẢNG. Cột số liệu căn phải (`text-right`), cột văn bản căn trái (`text-left`).
- **Ví dụ Bảng tổng hợp giờ làm việc:**

  | Mã NV | Họ tên | Vị trí | Số ca làm | Giờ làm thực tế |
  |:---|:---|:---|---:|---:|
  | NV002 | Trần Minh Anh | Pha chế | 6 ca | 36.0 giờ |
  | NV004 | Phạm Ngọc Linh | Phục vụ | 6 ca | 36.0 giờ |
  | NV005 | Võ Gia Huy | Bếp | 5 ca | 30.0 giờ |

- **Dòng tổng kết bắt buộc ở cuối:**
  > *Tổng cộng: 21 nhân viên STAFF, 126 ca và 630.0 giờ làm việc thực tế trong tuần.*

---

### 2.3. Câu hỏi về vi phạm đi trễ (Late Attendance Table)
- **Ví dụ Bảng thống kê đi trễ:**

  | Họ tên | Ngày làm | Ca làm việc | Giờ quy định | Giờ vào thực tế | Phút đi trễ |
  |:---|:---|:---|:---|:---|---:|
  | Huỳnh Nhật Long | 12/11/2026 | Ca chiều | 12:00 | 12:04 | +4 phút |
  | Hà Thị Nhi | 12/11/2026 | Ca sáng | 06:00 | 06:01 | +1 phút |

- **Dòng tổng kết:**
  > *Ghi nhận 2 trường hợp đi trễ trong tuần. Quản lý cần nhắc nhở nhân viên tuân thủ giờ giấc.*

---

### 2.4. Câu hỏi về tổng số / con số nổi bật (KPI & Metric Cards)
- **Quy tắc:** Hiển thị con số to rõ bằng khối thẻ `stats` kèm giải thích ngắn 1 câu.
- **Ví dụ khi hỏi "Có bao nhiêu yêu cầu nghỉ đang chờ duyệt?":**
  - Thẻ số: **0 đơn** (hoặc **X đơn**).
  - Diễn giải: *Hiện tại hệ thống không ghi nhận đơn xin nghỉ phép nào đang ở trạng thái Chờ duyệt.*
- **Ví dụ khi hỏi "Tuần này có bao nhiêu lượt chấm công?":**
  - Thẻ số: **113 lượt**.
  - Phân tích chi tiết:
    - Đúng giờ: 0 ca (hoặc X ca).
    - Đi trễ: 113 ca.
    - Thiếu giờ ra: 0 ca.

---

### 2.5. Câu hỏi về ca thiếu người (Shortage Shifts Table)
- **Quy tắc:** Nêu rõ Ngày, Ca, Vị trí, Số lượng cần, Số lượng đã phân công và Số lượng còn thiếu.
- **Ví dụ Bảng ca thiếu người:**

  | Ngày làm | Ca làm việc | Vị trí cần | Nhu cầu | Đã phân công | Còn thiếu |
  |:---|:---|:---|---:|---:|---:|
  | 16/11/2026 | Ca sáng | Pha chế | 2 | 1 | **1 người** |
  | 17/11/2026 | Ca tối | Phục vụ | 3 | 2 | **1 người** |

- **Nếu không có ca thiếu:**
  > *Tất cả các ca trong tuần đã được bố trí đủ 100% định biên nhân sự (126/126 lượt ca). Không có ca trực nào bị thiếu người.*

---

### 2.6. Câu hỏi về đăng ký ca khả dụng (Availability Table)
- **Ví dụ Bảng nhân viên đăng ký rảnh Chủ nhật:**

  | Họ tên | Vị trí | Ca đăng ký rảnh | Trạng thái đăng ký |
  |:---|:---|:---|:---|
  | Bùi Quốc Bảo | Pha chế | Ca sáng, Ca chiều | Khả dụng (AVAILABLE) |
  | Đỗ Khánh Vy | Thu ngân | Ca tối | Khả dụng (AVAILABLE) |

- **Tổng kết:**
  > *Tổng cộng có X nhân viên STAFF đã đăng ký sẵn sàng nhận ca vào Chủ nhật.*

---

### 2.7. Câu hỏi giải thích lịch làm việc (Schedule Explanation)
- **Quy tắc:** Trình bày theo 3 phần có phân cấp:
  1. **Mục tiêu xếp lịch:** Tối ưu hóa định biên ca, đảm bảo công bằng giờ làm giữa các nhân viên.
  2. **Các ràng buộc thực tế được áp dụng (từ bảng `rang_buoc`):**
     - Thời gian nghỉ tối thiểu giữa 2 ca: 12 giờ (`MIN_REST_HOURS`).
     - Số giờ làm tối đa mỗi ngày: 9 giờ (`MAX_HOURS_PER_DAY`).
     - Số giờ làm tối đa mỗi tuần: 48 giờ (`MAX_HOURS_PER_WEEK`).
     - Số ca tối đa mỗi ngày: 2 ca (`MAX_SHIFTS_PER_DAY`).
  3. **Kết quả đạt được:** 100% nhu cầu định biên được đáp ứng trọn vẹn.

---

## 3. QUY ĐỊNH CẤU TRÚC BLOCK DỮ LIỆU FRONTEND

Để đảm bảo Frontend (`MessageBlock.jsx`) render hoàn hảo:
- `text`: Đoạn văn bản, có hỗ trợ `whitespace-pre-wrap`.
- `table`: Bảng chuẩn với `title`, `columns: string[]`, `rows: any[][]`.
- `workforce_table`: Bảng hồ sơ nhân viên STAFF chuyên nghiệp với khả năng mở rộng xem chi tiết từng buổi làm.
- `stats`: Danh sách các thẻ KPI số liệu (`label`, `value`, `note`, `tone`).
- `chart`: Biểu đồ Recharts (`chartType: 'bar' | 'bar_late' | 'bar_hours' | 'bar_completion'`).
- `insight`: Hộp khuyến nghị điều hành nổi bật có màu sắc ngữ cảnh (`tone: 'good' | 'warn' | 'info'`).

