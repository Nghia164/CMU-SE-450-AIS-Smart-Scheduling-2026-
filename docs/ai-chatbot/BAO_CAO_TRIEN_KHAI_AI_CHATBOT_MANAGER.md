# BÁO CÁO NÂNG CẤP VÀ TRIỂN KHAI AI CHATBOT MANAGER – SMART SCHEDULING
**BÁO CÁO THÔNG MINH 7 NGÀY – BIỂU ĐỒ RECHARTS TRỰC QUAN – THANH CUỘN CỐ ĐỊNH – 100% MYSQL THẬT**

---

## 1. TỔNG QUAN NÂNG CẤP THEO YÊU CẦU

Dự án đã tiến hành rà soát toàn diện và nâng cấp trang `/manager/assistant` với 4 mục tiêu trọng tâm:
1. **Sửa lỗi thanh cuộn hội thoại:** Khắc phục triệt để hiện tượng tin nhắn nối dài làm kéo dãn toàn bộ trang. Thiết lập khung chat cố định, vùng tin nhắn cuộn độc lập (`overflow-y-auto`), header, sidebar và ô nhập câu hỏi luôn giữ nguyên vị trí, tự động cuộn khi có tin nhắn mới mà không gián đoạn khi xem tin cũ.
2. **Báo cáo đánh giá tình hình làm việc 7 ngày qua:** Hỗ trợ câu hỏi *"Tóm tắt và đánh giá tình hình làm việc của nhân viên trong 7 ngày qua"* (cùng các biến thể tương đương). Truy vấn MySQL thật (`nhan_viens`, `phan_cong_cas`, `ca_maus`, `cham_congs`, `yeu_cau_nghis`).
3. **Biểu đồ trực quan sinh động (Recharts):**
   - Biểu đồ 1: Số ca hoàn thành vs Chưa hoàn thành (`bar_completion`).
   - Biểu đồ 2: Thống kê số lần đi trễ theo nhân viên (`bar_late`).
   - Biểu đồ 3: Phân bố giờ làm thực tế theo nhân viên (`bar_hours`).
4. **Bảng đánh giá nhân viên khách quan & Nhận xét vận hành:**
   - Bảng 9 cột: Mã NV, Họ tên, Vị trí, Ca phân công, Hoàn thành, Đi trễ, Nghỉ phép, Giờ thực tế, Đánh giá thực tế.
   - Nhận xét tổng quan và cảnh báo tỷ lệ đi trễ / thiếu giờ ra.
5. **Bảo mật tuyệt đối:** Cấm truy cập thông tin lương (`muc_luong_gio`, `bang_luongs`), mật khẩu, địa chỉ nhà, email, số điện thoại. Giữ nguyên 100% `AiReplacementService`.

---

## 2. CHI TIẾT CÁC HẠNG MỤC ĐÃ THỰC HIỆN

### 2.1. Khắc phục thanh cuộn hội thoại & Layout (Frontend)

- **Cố định khung hiển thị (`AssistantPage.jsx`):**
  - Khung bao 2 cột (Sidebar + Chat Area) được thiết lập kích thước chuẩn xác: `h-[calc(100vh-215px)] min-h-[620px] max-h-[880px] overflow-hidden`.
  - Header, Sidebar lịch sử hội thoại và thanh nhập câu hỏi cố định 100%, không bị cuộn theo dòng tin nhắn.
- **Vùng cuộn độc lập:**
  - Vùng danh sách tin nhắn là vùng duy nhất có thanh cuộn: `flex-1 min-h-0 space-y-4 overflow-y-auto overflow-x-hidden px-5 py-5 scroll-smooth`.
  - Ngăn chặn hoàn toàn thanh cuộn ngang (`overflow-x-hidden`).
- **Thanh nhập câu hỏi cố định ở đáy:**
  - Thiết lập `shrink-0 px-4 pb-4 pt-2 bg-slate-100 border-t border-slate-200/70`, luôn ghim chắc chắn ở dưới cùng khung chat.
- **Tối ưu trải nghiệm cuộn thông minh:**
  - Sử dụng `prevMsgCount` ref để chỉ tự động cuộn xuống đáy khi có tin nhắn mới hoặc trạng thái đang suy nghĩ (`loading`). Khi người dùng đang lăn chuột xem tin nhắn cũ phía trên, giao diện giữ nguyên vị trí, không bị giật màn hình ngoài ý muốn.

### 2.2. Bổ sung chủ đề Báo cáo tổng kết 7 ngày (Backend `AiChatbotService.php`)

- **Nhận diện chủ đề `WEEKLY_SUMMARY`:**
  - Bắt các từ khóa: *"7 ngày"*, *"tóm tắt"*, *"đánh giá nhân viên"*, *"tình hình làm việc"*, *"báo cáo tuần"*, *"tổng kết tuần"*, v.v.
- **Truy vấn MySQL thật (`buildWeeklySummaryTopicData`):**
  - Lấy dữ liệu trong phạm vi 7 ngày gần nhất (`now->subDays(6)` đến `now`).
  - `nhan_viens`: Danh sách nhân sự hoạt động (`whereIn('trang_thai', ['ACTIVE', 'HOAT_DONG'])`), lọc bỏ thông tin nhạy cảm.
  - `phan_cong_cas`: Tổng số ca đã phân công, số nhân sự có phát sinh ca làm.
  - `cham_congs`: Đối soát chấm công thực tế, tính số ca hoàn thành (có đủ giờ vào và giờ ra hợp lệ), tính số lần đi trễ (`phut_di_tre > 0` hoặc vào sau giờ bắt đầu ca), số trường hợp thiếu giờ ra, tổng giờ làm thực tế theo nhân viên.
  - `yeu_cau_nghis`: Tổng số đơn nghỉ phép được duyệt trong tuần.
- **Tính toán chỉ số KPI:**
  - Tổng nhân sự hoạt động, nhân sự có ca làm.
  - Tổng ca phân công, số ca hoàn thành, số ca chưa hoàn thành, tỷ lệ hoàn thành (%).
  - Tổng lượt đi trễ, số ca thiếu giờ ra, tổng đơn xin nghỉ.
- **Nhận xét khách quan không định kiến:**
  - Căn cứ 100% vào số liệu: số ca chưa hoàn thành, số lần đi trễ, số ngày nghỉ phép.
  - Đưa ra cảnh báo vận hành khi tỷ lệ hoàn thành dưới 90% hoặc số lượt đi trễ vượt ngưỡng.

### 2.3. Tích hợp Biểu đồ Recharts (`MessageBlock.jsx`)

- Đã tích hợp `recharts` có sẵn trong dự án: `ResponsiveContainer`, `BarChart`, `Bar`, `XAxis`, `YAxis`, `Tooltip`, `CartesianGrid`, `Cell`.
- Hỗ trợ render block type `chart`:
  - **`bar_completion`**: Biểu đồ so sánh số ca hoàn thành (xanh ngọc Emerald) và chưa hoàn thành (cam Amber).
  - **`bar_late`**: Biểu đồ xếp hạng số lần đi trễ theo nhân viên (cam Amber) từ cao xuống thấp (top 8).
  - **`bar_hours`**: Biểu đồ phân bố tổng giờ làm thực tế theo nhân viên (xanh dương Brand) từ cao xuống thấp (top 8).
- Giao diện biểu đồ có lưới `strokeDasharray="3 3"`, nhãn trục X/Y rõ ràng, Tooltip nền trắng đổ bóng hiện đại, tương thích hoàn hảo giao diện Tailwind của Smart Scheduling.

### 2.4. Khối Table và Suggested Questions

- Nâng cấp render block `table` có hỗ trợ `block.title`, header đậm, viền mờ nhã nhặn, dòng xen kẽ dễ đọc.
- Bổ sung nhóm câu hỏi gợi ý chuẩn mực tại [`SuggestedQuestions.jsx`](file:///c:/xampp/htdocs/Smart_Scheduling/TongHop/smart-scheduling/src/pages/manager/assistant/SuggestedQuestions.jsx):
  - *Tóm tắt và đánh giá tình hình làm việc của nhân viên trong 7 ngày qua.*
  - *Ai thường xuyên đi trễ tuần này?*
  - *Những ca nào chưa hoàn thành trong tuần?*
  - *Tổng hợp giờ làm thực tế của nhân viên.*
  - *Ai nghỉ tuần này?*
  - *Ca nào đang thiếu người?*

---

## 3. KẾT QUẢ THỰC TẾ TRÊN MYSQL THẬT (SMART SCHEDULING DATABASE)

Kiểm tra trực tiếp với câu hỏi: *"Tóm tắt và đánh giá tình hình làm việc của nhân viên trong 7 ngày qua"*

### 3.1. Dữ liệu trích xuất thực tế (Từ 06/11/2026 đến 12/11/2026):
- **Nhân sự hoạt động:** 23 nhân sự (21 nhân sự có phát sinh ca làm việc).
- **Ca phân công:** 119 ca (113 ca đã hoàn thành, 6 ca chưa hoàn thành).
- **Tỷ lệ hoàn thành ca:** 95% (Đạt mức xuất sắc).
- **Lượt đi trễ:** 113 lượt (Cần quản lý nhắc nhở kỷ luật giờ giấc).
- **Thiếu giờ ra:** 0 ca (Dữ liệu chấm công đầy đủ).
- **Đơn xin nghỉ phép hợp lệ:** 1 đơn.

### 3.2. Cấu trúc câu trả lời trả về:
1. **Block `text`:** Lời dẫn tóm tắt thời gian và mục đích báo cáo.
2. **Block `stats`:** 6 thẻ KPI tổng quan với màu sắc trạng thái (info, good, warn).
3. **Block `chart` (3 biểu đồ Recharts):**
   - Tỷ lệ hoàn thành ca: Hoàn thành 113 vs Chưa hoàn thành 6.
   - Thống kê lượt đi trễ: Top nhân viên có lượt đi trễ ghi nhận từ chấm công thực tế.
   - Phân bố giờ làm thực tế: Top nhân viên có tổng giờ làm cao nhất (Tuấn Lê 37.6h, Trần Văn A 36.7h, ...).
4. **Block `table`:** Bảng 23 nhân viên với đầy đủ cột Mã NV, Họ tên, Vị trí, Phân công, Hoàn thành, Đi trễ, Nghỉ phép, Giờ thực tế và Đánh giá khách quan.
5. **Block `insight`:** Khuyến nghị quản lý chú ý tình trạng đi trễ và ghi nhận tỷ lệ hoàn thành ca cao.

---

## 4. KẾT QUẢ KIỂM THỬ TỰ ĐỘNG

### 4.1. Backend Feature Tests (`ManagerChatbotTest.php`):
Chạy lệnh `php artisan test --filter=ManagerChatbotTest`:
```
   PASS  Tests\Feature\ManagerChatbotTest
  ✓ scenario 01 ask leave returns real mysql data                                    1.19s  
  ✓ scenario 02 ask late attendance returns real mysql data                          0.09s  
  ✓ scenario 03 ask schedule returns real mysql data                                 0.08s  
  ✓ scenario 04 ask salary strictly rejected                                         0.09s  
  ✓ scenario 05 ask sensitive privacy strictly rejected                             0.08s  
  ✓ scenario 06 out of scope strictly rejected before gemini                        0.09s  
  ✓ scenario 07 empty mysql reports no data no hallucination                         0.08s  
  ✓ scenario 08 system error handled gracefully                                      0.09s  
  ✓ scenario 09 gemini payload strictly whitelisted                                  0.15s  
  ✓ scenario 10 no payroll table touched                                             0.07s  
  ✓ scenario 11 staff forbidden 403                                                  0.07s  
  ✓ scenario 12 ai replacement service intact                                        0.11s  
  ✓ scenario 13 weekly summary report and charts                                     0.12s  

  Tests:    13 passed (81 assertions)
  Duration: 2.91s
```

### 4.2. Backend Payroll Tests (`ManagerPayrollTest.php`):
Chạy lệnh `php artisan test --filter=ManagerPayrollTest`:
```
   PASS  Tests\Feature\ManagerPayrollTest
  ✓ ten hours wage bonus and no night surcharge                                      1.26s  
  ✓ holiday multiplier calculation                                                   0.08s  
  ✓ open shift bonus approved only and no duplicate                                  0.08s  
  ✓ lock payroll idempotent and snapshot immutability                                0.10s  
  ✓ staff cannot access manager payroll api                                          0.08s  

  Tests:    5 passed (23 assertions)
  Duration: 2.14s
```

### 4.3. Frontend Build (`smart-scheduling`):
Chạy lệnh `npm run build`:
```
✓ 2702 modules transformed.
dist/index.html                     0.50 kB │ gzip:   0.34 kB
dist/assets/index-BenyMaEM.css     85.76 kB │ gzip:  15.19 kB
dist/assets/index-DUZwlGyN.js   2,025.64 kB │ gzip: 577.81 kB
✓ built in 3.23s
```
Biên dịch thành công 100%, không phát sinh lỗi cú pháp hay thiếu sót thư viện.

---

## 5. HƯỚNG DẪN HOÀN TÁC (ROLLBACK PROCEDURE)

Nếu cần hoàn tác các chỉnh sửa nâng cấp vừa thực hiện:

```powershell
# 1. Hoàn tác Frontend
cd smart-scheduling
git checkout -- src/pages/manager/assistant/AssistantPage.jsx
git checkout -- src/pages/manager/assistant/MessageBlock.jsx
git checkout -- src/pages/manager/assistant/SuggestedQuestions.jsx
cd ..

# 2. Hoàn tác Backend
cd Be_tao_lich
git checkout -- app/Services/AiChatbotService.php
git checkout -- app/Http/Controllers/QuanLy/ChatbotController.php
git checkout -- tests/Feature/ManagerChatbotTest.php
cd ..
```
