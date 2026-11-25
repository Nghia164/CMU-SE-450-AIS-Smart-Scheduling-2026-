# BÁO CÁO ĐIỀU TRA: NGUYÊN NHÂN MANAGER KHÔNG NHẬN ĐƯỢC EMAIL KHI CHẤP NHẬN YÊU CẦU ĐỔI CA

**Dự án:** Smart Scheduling 2  
**Thời gian điều tra:** 12/11/2026  
**Chế độ thực hiện:** 100% READ-ONLY (Không sửa mã nguồn, không sửa cấu hình, không thay đổi database).

---

## 1. TỔNG QUAN VẤN ĐỀ VÀ KẾT LUẬN NHANH

### 1.1. Hiện tượng thực tế
- Nhân viên gửi yêu cầu đổi ca.
- Manager mở giao diện quản trị và thực hiện chấp nhận yêu cầu đổi ca.
- Nghiệp vụ chấp nhận đổi ca thành công, lịch làm việc của 2 nhân viên được cập nhật trong database.
- **Hiện tượng:** Email thông báo kết quả phê duyệt không gửi về Gmail của Manager.

### 1.2. Kết luận chính xác
1. **Manager không nhận được email vì chức năng này CHƯA ĐƯỢC LẬP TRÌNH trong Backend.**
2. Tại thời điểm Manager phê duyệt yêu cầu đổi ca, hệ thống Laravel Backend **chỉ lập trình gửi thông báo và email cho 2 nhân viên tham gia đổi ca** (`nguoi_gui_id` và `nguoi_nhan_id`).
3. Hoàn toàn **không có bất kỳ dòng mã nào** chỉ định gửi thông báo nội bộ hay gửi email xác nhận về cho Manager vừa thực hiện thao tác duyệt.
4. Hệ thống Gmail SMTP và dịch vụ `ThongBaoService` hoạt động bình thường, email đã gửi thành công tới 2 nhân viên đổi ca (ghi nhận `da_gui_mail = 1` trong bảng `thong_baos`).

---

## 2. TRUY VẾT CHI TIẾT LUỒNG NGHIỆP VỤ ĐỔI CA

### 2.1. Bản đồ luồng xử lý thực tế

```mermaid
sequenceDiagram
    autonumber
    actor StaffA as Nhân viên yêu cầu (Gửi)
    actor StaffB as Đồng nghiệp (Nhận)
    actor Manager as Quản lý (Manager)
    participant FE as Frontend React
    participant API as Laravel Routing (api.php)
    participant Ctrl as QuanLy\DoiCaController
    participant Svc as DoiCaService
    participant Notif as ThongBaoService
    participant DB as MySQL (smart_scheduling_temp_restore)
    participant SMTP as Google Gmail SMTP

    Note over StaffA, StaffB: Bước 1: Nhân viên tạo yêu cầu & Đồng nghiệp đồng ý
    StaffA->>FE: Tạo yêu cầu đổi ca
    FE->>API: POST /api/staff/shift-exchange
    API->>DB: INSERT yeu_cau_doi_cas (trạng thái: PENDING_PEER)
    API->>Notif: guiChoNhanVien([nguoi_nhan_id])
    Notif->>SMTP: Gửi email cho Staff B
    StaffB->>FE: Đồng ý đổi ca
    FE->>API: POST /api/staff/shift-exchange/{id}/respond
    API->>DB: UPDATE yeu_cau_doi_cas (trạng thái: PENDING_MANAGER)
    Note over API: (Không có thông báo/email nào gửi cho Manager tại bước này)

    Note over Manager, SMTP: Bước 2: Manager phê duyệt yêu cầu đổi ca
    Manager->>FE: Nhấn "Phê duyệt" (Approve)
    FE->>API: POST /api/manager/shift-exchange/{id}/approve
    API->>Ctrl: approve(Request, id)
    Ctrl->>Svc: pheDuyetYeuCau(req, managerTaiKhoanId, note)
    Svc->>DB: DB Transaction: Hoán đổi phan_cong_cas & cập nhật req.trang_thai = 'APPROVED'
    Svc-->>Ctrl: [true, null]
    
    rect rgb(255, 235, 235)
    Note over Ctrl, Notif: ĐIỂM NGHẼN LOGIC: CHỈ GỬI CHO 2 NHÂN VIÊN
    Ctrl->>Notif: guiChoNhanVien([nguoi_gui_id, nguoi_nhan_id], 'Yêu cầu đổi ca đã được duyệt', ...)
    end

    Notif->>DB: INSERT thong_baos (chỉ cho tai_khoan_id của Staff A & Staff B)
    Notif->>SMTP: Mail::to()->send(new ThongBaoMail(...)) gửi tới email của Staff A & Staff B
    SMTP-->>Notif: 250 OK (Gửi thành công)
    Notif->>DB: UPDATE thong_baos SET da_gui_mail = 1
    Ctrl-->>FE: HTTP 200 { status: true, message: 'Đã phê duyệt...' }
    Note over Manager: Manager KHÔNG nhận được email vì không nằm trong danh sách người nhận!
```

---

### 2.2. Trả lời 10 câu hỏi điều tra nghiệp vụ

| STT | Câu hỏi | Câu trả lời xác minh từ mã nguồn |
|:---:|---|---|
| **1** | **API nào xử lý hành động Manager chấp nhận đổi ca?** | `POST /api/manager/shift-exchange/{id}/approve` (cùng các alias tương thích: `POST /api/manager/shift-exchange/approve`, `POST /api/admin/shift-exchange/{id?}/approve`). |
| **2** | **Route nằm ở file nào?** | `Be_tao_lich/routes/api.php`, dòng 283-284 và dòng 290-291, nằm trong nhóm middleware `auth:sanctum` và `must_change_password`. |
| **3** | **Controller nào xử lý?** | `App\Http\Controllers\QuanLy\DoiCaController` tại file `Be_tao_lich/app/Http/Controllers/QuanLy/DoiCaController.php`. |
| **4** | **Hàm nào thực hiện cập nhật trạng thái?** | - Controller: Hàm `approve(Request $request, $id = null)` (dòng 119 - 164).<br>- Service xử lý dữ liệu: Hàm `pheDuyetYeuCau(YeuCauDoiCa $req, int $managerTaiKhoanId, ?string $managerNote = null)` trong `Be_tao_lich/app/Services/DoiCaService.php` (dòng 416 - 468). |
| **5** | **Sau khi chấp nhận có gọi `ThongBaoService` không?** | **CÓ**. Gọi tại dòng 143 của `QuanLy\DoiCaController.php`: <br>`ThongBaoService::guiChoNhanVien([$req->nguoi_gui_id, $req->nguoi_nhan_id], ...);` |
| **6** | **Có tạo bản ghi thông báo trong `thong_baos` không?** | **CÓ**, nhưng **chỉ tạo cho 2 nhân viên đổi ca**. Hoàn toàn **KHÔNG** tạo bản ghi thông báo nào cho Manager (`tai_khoan_id = 1`). |
| **7** | **Có gọi `Mail::to()->send()` không?** | **CÓ**. Hàm `ThongBaoService::guiChoTaiKhoan` (dòng 37) gọi `Mail::to($tk->email)->send(new ThongBaoMail(...))`. Email được gửi **đồng bộ (synchronous)** trực tiếp qua SMTP Gmail. |
| **8** | **Email được gửi cho nhân viên hay Manager?** | **Chỉ gửi cho 2 nhân viên** (`nguoi_gui_id` và `nguoi_nhan_id`). **Không gửi cho Manager.** |
| **9** | **Địa chỉ email người nhận được lấy từ bảng nào?** | Lấy từ bảng `tai_khoans.email`. Truy vấn thông qua `nhan_vien_id` -> tìm `tai_khoan_id` trong bảng `nhan_viens` -> lấy thông tin `email` từ bảng `tai_khoans`. |
| **10** | **Có điều kiện nào khiến việc gửi email bị bỏ qua không?** | - Với nhân viên: Bị bỏ qua nếu tài khoản có trạng thái `trang_thai = 'LOCKED'` hoặc cột `email` rỗng.<br>- Với Manager: **Bị bỏ qua hoàn toàn 100% vì Controller không truyền Manager vào danh sách nhận!** |

---

## 3. ĐỐI CHIẾU THIẾT KẾ THÔNG BÁO VÀ NGHIỆP VỤ HIỆN TẠI

### 3.1. Phân tích các bước trong chu trình đổi ca

1. **Khi nhân viên (Staff A) gửi yêu cầu đổi ca cho đồng nghiệp (Staff B):**
   - File: `Be_tao_lich/app/Http/Controllers/NhanVien/DoiCaController.php` (dòng 295 - 301).
   - Hệ thống gọi: `ThongBaoService::guiChoNhanVien([$recipientId], 'Bạn có yêu cầu đổi ca mới', ...)`
   - Kết quả: Thông báo và email chỉ gửi đến Staff B (`nguoi_nhan_id`). Quản lý chưa nhận được thông báo ở bước này.

2. **Khi đồng nghiệp (Staff B) chấp nhận (respond action = 'accept'):**
   - File: `Be_tao_lich/app/Http/Controllers/NhanVien/DoiCaController.php` (dòng 351 - 370).
   - Hệ thống cập nhật: `$req->trang_thai = 'PENDING_MANAGER'`.
   - Kết quả: **Backend KHÔNG hề gọi bất kỳ thông báo hay email nào** (kể cả cho Manager hay Staff A).
   - *Ghi chú:* Trên Frontend file `smart-scheduling/src/services/shiftExchangeService.js` (dòng 145-152) có gọi hàm `createNotification({... recipientRole: 'manager'})`, tuy nhiên hàm `createNotification` trong `notificationService.js` đã bị lập trình thành hàm rỗng `return null;` (no-op) vì client không được phép tự tạo thông báo trực tiếp. Do đó Manager không nhận được email/thông báo khi có ca chuyển sang chờ duyệt.

3. **Khi Manager chấp nhận yêu cầu đổi ca (approve):**
   - File: `Be_tao_lich/app/Http/Controllers/QuanLy/DoiCaController.php` (dòng 143 - 149):
   ```php
   ThongBaoService::guiChoNhanVien(
       [$req->nguoi_gui_id, $req->nguoi_nhan_id],
       'Yêu cầu đổi ca đã được duyệt',
       'Quản lý đã phê duyệt yêu cầu đổi ca. Lịch làm việc của bạn đã được cập nhật.',
       'shift_exchange',
       '/employees/schedule'
   );
   ```
   - Hàm `guiChoNhanVien` chỉ nhận mảng ID nhân viên: `[$req->nguoi_gui_id, $req->nguoi_nhan_id]`.
   - **Không có tham số hay lệnh nào gửi cho Manager (`managerTaiKhoanId` hoặc `ThongBaoService::guiChoQuanLy`).**

### 3.2. Bản chất nghiệp vụ
- Trong tư duy thiết kế hiện tại của module: **"Người thực hiện phê duyệt không cần nhận email thông báo về chính hành động mà họ vừa nhấn"**, mà thông báo kết quả duyệt được ưu tiên gửi tới các bên bị tác động (2 nhân viên đổi ca).
- Nếu nghiệp vụ sản phẩm yêu cầu Manager cũng phải nhận được 1 email xác nhận hành động duyệt (hoặc các Manager khác cùng chi nhánh nhận thông báo đối soát), thì đây là **tính năng CHƯA ĐƯỢC PHÁT TRIỂN / CHƯA ĐƯỢC LẬP TRÌNH (Missing Feature)**, không phải lỗi sập mạng, lỗi cấu hình Gmail hay lỗi code crash.

---

## 4. KIỂM TRA CẤU HÌNH GMAIL VÀ DỊCH VỤ MAIL

### 4.1. Thông số cấu hình thực tế trong `.env` và `config/mail.php`
*(Tuyệt đối bảo mật: Mật khẩu và token đã được che dấu)*

- `MAIL_MAILER`: `smtp`
- `MAIL_HOST`: `smtp.gmail.com`
- `MAIL_PORT`: `587`
- `MAIL_USERNAME`: `smartscheduling2026@gmail.com`
- `MAIL_PASSWORD`: `[REDACTED / APP PASSWORD ĐÃ CẤU HÌNH]`
- `MAIL_ENCRYPTION`: `tls`
- `MAIL_FROM_ADDRESS`: `smartscheduling2026@gmail.com`
- `MAIL_FROM_NAME`: `Smart Scheduling`
- `QUEUE_CONNECTION`: `database`

### 4.2. Cơ chế gửi mail (Queue vs Synchronous)
- Class Mailable: `App\Mail\ThongBaoMail` (file: `Be_tao_lich/app/Mail/ThongBaoMail.php`):
  ```php
  class ThongBaoMail extends Mailable { ... }
  ```
  Class này **KHÔNG** `implements ShouldQueue`.
- Lệnh gửi trong `ThongBaoService.php` (dòng 37):
  ```php
  Mail::to($tk->email)->send(new ThongBaoMail($tieuDe, $noiDung, $duongDan));
  $tb->update(['da_gui_mail' => true]);
  ```
- **Kết luận về hàng đợi:** Hệ thống **KHÔNG sử dụng Queue** cho việc gửi thông báo email. Email được gửi đồng bộ (Synchronous) ngay trong vòng đời request HTTP. Do đó không có chuyện Job bị kẹt trong bảng `jobs` hay thiếu queue worker.

### 4.3. Exception Handling và Logging
- Toàn bộ khối gửi mail được bọc trong `try ... catch (\Throwable $e)`:
  ```php
  try {
      Mail::to($tk->email)->send(new ThongBaoMail($tieuDe, $noiDung, $duongDan));
      $tb->update(['da_gui_mail' => true]);
  } catch (\Throwable $e) {
      Log::warning('Gửi mail thông báo thất bại: ' . $e->getMessage());
  }
  ```
- **Cơ chế fail-safe:** Nếu gửi email thất bại (ví dụ sai mật khẩu SMTP, mất mạng), Exception được ghi vào log warning tại `storage/logs/laravel.log`, và trạng thái `da_gui_mail` vẫn giữ nguyên là `0` (false). Lỗi mail không làm ngắt quãng hay rollback nghiệp vụ duyệt đổi ca.
- **Tính chính xác của cờ `da_gui_mail`:** Cờ `da_gui_mail = 1` chỉ được cập nhật sau khi hàm `Mail::to()->send()` thực thi thành công không văng lỗi. Không có nguy cơ bị đánh dấu `da_gui_mail = 1` ảo khi gửi mail thất bại.

---

## 5. BẰNG CHỨNG THỰC TẾ TỪ DATABASE `smart_scheduling_temp_restore`

Kiểm tra trực tiếp dữ liệu thực tế tại thời điểm điều tra:

### 5.1. Tài khoản Quản lý (`tai_khoans`)
```json
{
  "tai_khoan_id": 1,
  "email": "lehaductuan05@gmail.com",
  "vai_tro": "MANAGER",
  "trang_thai": "ACTIVE"
}
```
*Nhân viên liên kết:* `nhan_vien_id = 1` (Nguyễn Minh Quân).

### 5.2. Đơn đổi ca thực tế vừa được duyệt (`yeu_cau_doi_cas` đơn #21)
```json
{
  "doi_ca_id": 21,
  "nguoi_gui_id": 12,
  "nguoi_nhan_id": 10,
  "ca_gui_id": 1425,
  "ca_nhan_id": 0,
  "ly_do": "bạn đang bận cần cậu giúp",
  "trang_thai": "APPROVED",
  "thoi_gian_phan_hoi": "12/11/2026 08:13",
  "nguoi_duyet_id": 1,
  "thoi_gian_duyet": "2026-11-12 08:14:08",
  "created_at": "2026-11-12 08:11:01",
  "updated_at": "2026-11-12 08:14:08"
}
```
- Người yêu cầu: `nguoi_gui_id = 12` (Dương Bảo Trân, `tai_khoan_id = 12`, email: `nhanvien11@example.com`).
- Người nhận ca: `nguoi_nhan_id = 10` (Ngô Thảo My, `tai_khoan_id = 10`, email: `nhanvien9@example.com`).
- Người duyệt: `nguoi_duyet_id = 1` (Manager: `lehaductuan05@gmail.com`).

### 5.3. Các bản ghi thông báo nội bộ sinh ra trong `thong_baos`
| thong_bao_id | tai_khoan_id | Người nhận | Tiêu đề | da_gui_mail | created_at |
|:---:|:---:|---|---|:---:|:---:|
| **1** | 10 | Ngô Thảo My (Staff B) | Bạn có yêu cầu đổi ca mới | 1 | 2026-11-12 08:11:01 |
| **2** | 10 | Ngô Thảo My (Staff B) | Yêu cầu đổi ca đã được duyệt | 1 | 2026-11-12 08:14:08 |
| **3** | 12 | Dương Bảo Trân (Staff A) | Yêu cầu đổi ca đã được duyệt | 1 | 2026-11-12 08:14:12 |

**Đối chiếu quan trọng:**
- Sau khi duyệt đơn #21 lúc 08:14:08, bảng `thong_baos` sinh ra chính xác 2 bản ghi (#2 và #3) cho 2 nhân viên (`tai_khoan_id` 10 và 12).
- Cả 2 bản ghi đều có `da_gui_mail = 1`, tức SMTP Gmail đã gửi thành công tới 2 hòm thư này.
- **Hoàn toàn không có bất kỳ bản ghi nào trong bảng `thong_baos` dành cho `tai_khoan_id = 1` (Manager `lehaductuan05@gmail.com`).**

---

## 6. BẢNG TỔNG HỢP CÔNG ĐOẠN THEO YÊU CẦU

| Công đoạn | File | Hàm | Kết quả |
|---|---|---|---|
| **Manager chấp nhận đổi ca** | `Be_tao_lich/routes/api.php` | Route `POST /api/manager/shift-exchange/{id}/approve` | Nhận request từ UI Manager, xác thực token Sanctum hợp lệ, chuyển đến controller. |
| **Cập nhật Database** | `Be_tao_lich/app/Services/DoiCaService.php` | `pheDuyetYeuCau()` | Chạy DB Transaction: chuyển ca làm việc sang nhân viên nhận, cập nhật `trang_thai = 'APPROVED'`, `nguoi_duyet_id = 1`, `thoi_gian_duyet = now()`. Thành công 100%. |
| **Tạo thông báo** | `Be_tao_lich/app/Http/Controllers/QuanLy/DoiCaController.php` | `approve()` | Gọi `ThongBaoService::guiChoNhanVien([$req->nguoi_gui_id, $req->nguoi_nhan_id], ...)`. Tạo 2 record trong bảng `thong_baos` cho 2 nhân viên. **Bỏ sót Manager.** |
| **Xác định email Manager** | `Be_tao_lich/app/Http/Controllers/QuanLy/DoiCaController.php` | `approve()` | **KHÔNG THỰC HIỆN**. Không có code lấy email của Manager hay truyền `managerTaiKhoanId` vào `ThongBaoService`. |
| **Gửi email** | `Be_tao_lich/app/Services/ThongBaoService.php` | `guiChoTaiKhoan()` | Lấy email từ `tai_khoans` của 2 nhân viên và gửi qua `Mail::to()->send()`. Không gửi mail cho Manager vì không có trong danh sách. |
| **Ghi nhận kết quả** | `Be_tao_lich/app/Services/ThongBaoService.php` | `guiChoTaiKhoan()` | Ghi nhận `da_gui_mail = 1` cho 2 thông báo của nhân viên. Không có lỗi SMTP. |

---

## 7. TRẢ LỜI CÁC CÂU HỎI KẾT QUẢ BÁO CÁO (MỤC 7)

1. **Khi Manager chấp nhận đổi ca, hệ thống hiện có gửi email không?**
   - **CÓ gửi email**, nhưng **chỉ gửi cho 2 nhân viên tham gia đổi ca**.
   - **KHÔNG gửi email cho Manager.**
2. **Nếu có, email gửi cho ai?**
   - Gửi cho Nhân viên tạo yêu cầu (`nguoi_gui_id`) và Nhân viên nhận ca (`nguoi_nhan_id`).
3. **Nếu không gửi về Manager, nguyên nhân nằm ở Frontend, Backend, Notification Service hay SMTP?**
   - **Nguyên nhân nằm ở Backend Controller**: Cụ thể trong file `Be_tao_lich/app/Http/Controllers/QuanLy/DoiCaController.php` tại hàm `approve()`, Backend chỉ gọi hàm gửi cho 2 nhân viên mà không gọi gửi cho Manager.
4. **Có tạo thông báo nội bộ không?**
   - Có tạo thông báo nội bộ trong bảng `thong_baos`, nhưng cũng chỉ tạo cho 2 nhân viên, không tạo cho Manager.
5. **Có ghi nhận trạng thái gửi email chính xác không?**
   - **Rất chính xác**. Trạng thái `da_gui_mail` được lưu là `1` ngay sau khi hàm `Mail::send()` hoàn thành mà không có lỗi.
6. **Có lỗi cấu hình Gmail không?**
   - **KHÔNG có lỗi**. Cấu hình SMTP Gmail (`smtp.gmail.com:587`, TLS, Username, App Password) đang hoạt động ổn định và gửi thư thực tế thành công.
7. **Có sử dụng queue nhưng chưa chạy worker không?**
   - **KHÔNG**. Hệ thống gửi mail đồng bộ (Synchronous), không đưa vào hàng đợi (`ThongBaoMail` không dùng `ShouldQueue`), bảng `jobs` hoàn toàn rỗng.
8. **Có lỗi logic khiến email không được gọi không?**
   - Không có lỗi crash logic hay exception bị che giấu; chỉ đơn thuần là logic nghiệp vụ được code chưa từng bao gồm việc gửi email cho Manager.

---

## 8. PHÂN LOẠI NGUYÊN NHÂN VÀ ĐÁNH GIÁ MỨC ĐỘ

### 8.1. Phân loại nguyên nhân

> **NGUYÊN NHÂN ĐƯỢC CHỌN:**
> **A. Chưa lập trình gửi email cho Manager.**

**Bằng chứng xác thực tuyệt đối:**
- Tại dòng 143 của `Be_tao_lich/app/Http/Controllers/QuanLy/DoiCaController.php`:
  ```php
  ThongBaoService::guiChoNhanVien(
      [$req->nguoi_gui_id, $req->nguoi_nhan_id],
      'Yêu cầu đổi ca đã được duyệt',
      'Quản lý đã phê duyệt yêu cầu đổi ca. Lịch làm việc của bạn đã được cập nhật.',
      'shift_exchange',
      '/employees/schedule'
  );
  ```
  Code chỉ truyền mảng 2 phần tử `[$req->nguoi_gui_id, $req->nguoi_nhan_id]`.
- Trong `ThongBaoService.php`, có sẵn phương thức:
  - `ThongBaoService::guiChoTaiKhoan([$managerTaiKhoanId], ...)`
  - Hoặc `ThongBaoService::guiChoQuanLy(...)`
  nhưng hàm `approve()` không gọi các phương thức này.

### 8.2. Đánh giá mức độ nghiêm trọng
- **Mức độ:** **THẤP - TRUNG BÌNH (Thiếu tính năng / Feature Request, không phải lỗi hệ thống).**
- Nghiệp vụ cốt lõi (đổi ca làm việc giữa 2 nhân viên, cập nhật database, đảm bảo tính toàn vẹn lịch trực) hoạt động chính xác 100%.
- Các bên liên quan trực tiếp cần biết kết quả (2 nhân viên) đều nhận được thông báo in-app và email thông báo thành công.

### 8.3. Đề xuất phương án bổ sung (Tham khảo, KHÔNG tự ý sửa mã nguồn)

Nếu nghiệp vụ mong muốn Manager nhận được email xác nhận khi duyệt đơn đổi ca, có thể bổ sung như sau:

1. **Phương án gửi email biên nhận cho chính Manager vừa duyệt:**
   Trong `Be_tao_lich/app/Http/Controllers/QuanLy/DoiCaController.php`, tại hàm `approve()` (ngay sau dòng 149), bổ sung:
   ```php
   // Gửi email xác nhận thao tác cho chính Manager vừa duyệt đơn
   ThongBaoService::guiChoTaiKhoan(
       [$managerTaiKhoanId],
       'Xác nhận phê duyệt đổi ca thành công',
       "Bạn đã phê duyệt thành công yêu cầu đổi ca #{$req->doi_ca_id} giữa nhân viên {$req->nguoiGui->ho_ten} và {$req->nguoiNhan->ho_ten}.",
       'shift_exchange',
       '/admin/shift-exchange'
   );
   ```

2. **Phương án gửi thông báo cho Manager khi nhân viên B đồng ý đổi ca (chờ duyệt):**
   Trong `Be_tao_lich/app/Http/Controllers/NhanVien/DoiCaController.php`, tại hàm `respond()` khi `action === 'accept'` (sau dòng 363), nên bổ sung:
   ```php
   ThongBaoService::guiChoQuanLy(
       'Có yêu cầu đổi ca mới cần phê duyệt',
       "Nhân viên {$req->nguoiNhan->ho_ten} đã đồng ý nhận/đổi ca với {$req->nguoiGui->ho_ten}. Vui lòng phê duyệt.",
       'shift_exchange',
       '/admin/shift-exchange'
   );
   ```
   Điều này giúp Manager nhận được thông báo ngay khi có ca cần duyệt, thay vì phải tự mở trang quản trị để kiểm tra.

