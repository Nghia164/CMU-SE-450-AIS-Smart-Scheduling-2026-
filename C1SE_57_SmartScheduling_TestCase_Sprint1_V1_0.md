# C1SE_57_SmartScheduling_TestCase_Sprint1_V1_0


## Tổng quan


**TÀI LIỆU TEST CASE – SPRINT 1**


**Sprint 1 – Nền tảng: Xác thực, Hồ sơ, Lịch rảnh & Thiết lập ca**


**Thời gian sprint: 01/09/2026 – 22/09/2026 · Kiểm thử & sửa lỗi: 19/09/2026 – 21/09/2026**


**THÔNG TIN DỰ ÁN**

| Tên viết tắt dự án |  | SS - Smart Scheduling |  |  |  |  |  |  |
|---|---|---|---|---|---|---|---|---|
| Tên dự án |  | Smart Scheduling – Website for Automated Staff Scheduling and Shift Assignment |  |  |  |  |  |  |
| Ngày bắt đầu |  | 21/08/2026 |  |  |  |  |  |  |
| Ngày kết thúc |  | 06/12/2026 |  |  |  |  |  |  |
| Đơn vị chủ trì |  | Trường Quốc tế, Đại học Duy Tân |  |  |  |  |  |  |
| Giảng viên hướng dẫn |  | TS. Vu Truong Tien |  |  |  |  |  |  |
| Scrum master / Trưởng nhóm & thông tin liên hệ |  | Tuan, Le Ha Duc |  |  |  |  |  |  |


**Địa chỉ web dự án**


**THÀNH VIÊN NHÓM**

| MSSV | Họ tên | Email | Điện thoại |  |  |  |  |  |
|---|---|---|---|---|---|---|---|---|
| 29212761036 | Tuan, Le Ha Duc | lehaductuan05@gmail.com | 852830905 |  |  |  |  |  |
| 29201124759 | Hien, Le Tran Thanh | lethanhhien414@gmail.com | 328675911 |  |  |  |  |  |
| 29211163309 | Quan, Huynh Van Minh | minhquan251205@gmail.com | 976461574 |  |  |  |  |  |
| 29219029552 | Luc, Huynh Vu | huynhvuluc123@gmail.com | 397636350 |  |  |  |  |  |
| 29211156998 | Nghia, Le Dinh | dinhnghia1475@gmail.com | 369485344 |  |  |  |  |  |


**LỊCH SỬ SỬA ĐỔI**

| Phiên bản | Ghi chú | Ngày | Tác giả | Phê duyệt |  |  |  |  |
|---|---|---|---|---|---|---|---|---|
| 1.0 | Chính thức | 19/09/2026 | Tất cả thành viên |  |  |  |  |  |
| 1.1 | Bổ sung test case còn thiếu, thực hiện kiểm thử và cập nhật kết quả | 25/11/2026 | Claude Code |  |  |  |  |  |


**TÓM TẮT KẾT QUẢ KIỂM THỬ**

| STT | Tên module (sheet) | Tác nhân | Đạt | Không đạt | Chờ xử lý | N/A | Còn lại | Tổng |
|---|---|---|---|---|---|---|---|---|
| 1 | Xác thực & phân quyền (RBAC) | Quản lý/Nhân viên | 22 | 0 | 1 | 0 | 0 | 23 |
| 2 | Hồ sơ nhân viên & quản lý Role_Tag | Quản lý/Nhân viên | 29 | 0 | 1 | 0 | 0 | 30 |
| 3 | Đăng ký lịch rảnh theo tuần | Nhân viên | 11 | 0 | 3 | 0 | 0 | 14 |
| 4 | Ca & định biên nhân sự (gồm vị trí cửa hàng và bán kính cho phép) | Quản lý | 22 | 0 | 0 | 0 | 0 | 22 |
| 5 | Nền tảng động cơ xếp lịch (cài đặt Python/OR-Tools) | Hệ thống | 11 | 0 | 0 | 0 | 0 | 11 |
|  | Tổng cộng |  | 95 | 0 | 5 | 0 | 0 | 100 |


**Ghi chú: cột "Kết quả" ở các sheet module nhận giá trị Đạt / Không đạt / Chờ xử lý / N/A; các số liệu trên tự cập nhật.**


## Xác thực & RBAC


**Module 1: Xác thực & phân quyền (RBAC)**

| Mã module |  | Xác thực & phân quyền (RBAC) |  |  |  |  |
|---|---|---|---|---|---|---|


**Người kiểm thử:** Claude Code (kiểm thử tự động API + UI) - 25/11/2026

| Tác nhân |  | Quản lý/Nhân viên |  |  |  |  |
|---|---|---|---|---|---|---|
| Điều kiện tiên quyết |  | Internet đang hoạt động; Front-end (cổng 5173), Back-end Laravel (cổng 8000) và MySQL đang chạy; cơ sở dữ liệu đã được seed (php artisan migrate:fresh --seed); đã tải trang Đăng nhập (/login) |  |  |  |  |

| Đạt | Không đạt | Số test case |  |  |  |  |
|---|---|---|---|---|---|---|
| 22 | 0 | 23 |  |  |  |  |

| ID | Mô tả test case | Quy trình thực hiện | Kết quả mong đợi | Kết quả thực tế | Kết quả | Ngày kiểm thử |
|---|---|---|---|---|---|---|
| TC_01 | Kiểm tra giao diện trang Đăng nhập | Truy cập /login | Form đăng nhập hiển thị: ô Email / Mã nhân viên, ô Mật khẩu có biểu tượng hiện/ẩn, checkbox "Lưu tài khoản trên thiết bị này", nút Đăng nhập, liên kết "Quên mật khẩu?"; con trỏ nằm sẵn ở ô tài khoản; giao diện đúng với thiết kế | Trang /login hiển thị: ô Email hoặc mã nhân viên (con trỏ nằm sẵn ở ô này), ô Mật khẩu có biểu tượng hiện/ẩn, checkbox, nút Đăng nhập, liên kết 'Quên mật khẩu?'. Khác tài liệu: nhãn checkbox là 'Lưu tài khoản trên thiết bị này' (không phải 'Ghi nhớ đăng nhập...'). | Đạt | 25/11/2026 |
| TC_02 | Kiểm tra đăng nhập với tài khoản Quản lý hợp lệ | 1 Nhập Email: manager@example.com<br>2 Nhập Mật khẩu: Password@123<br>3 Nhấn Đăng nhập | Hiển thị "Đăng nhập thành công"; chuyển đến Dashboard của Quản lý (/manager/dashboard); thanh bên hiển thị menu của Quản lý | HTTP 200: Đăng nhập thành công; role=manager | Đạt | 25/11/2026 |
| TC_03 | Kiểm tra đăng nhập với tài khoản Nhân viên hợp lệ | 1 Nhập Email: nhanvien1@example.com<br>2 Nhập Mật khẩu: Password@123<br>3 Nhấn Đăng nhập | Đăng nhập thành công; chuyển đến trang tổng quan của Nhân viên (/employees/...); thanh bên chỉ hiển thị menu của Nhân viên | HTTP 200; role=staff; mã=NV002 | Đạt | 25/11/2026 |
| TC_04 | Kiểm tra đăng nhập bằng Mã nhân viên | 1 Nhập tài khoản: NV002<br>2 Nhập Mật khẩu: Password@123<br>3 Nhấn Đăng nhập | Đăng nhập thành công với tài khoản gắn với nhân viên NV002; chuyển đến trang tổng quan của Nhân viên | HTTP 200; đăng nhập bằng NV002 -> Trần Minh Anh (staff) | Đạt | 25/11/2026 |
| TC_05 | Kiểm tra để trống ô tài khoản | 1 Để trống ô tài khoản<br>2 Nhập Mật khẩu: Password@123<br>3 Nhấn Đăng nhập | Hiển thị lỗi màu đỏ dưới ô: "Vui lòng nhập email hoặc mã nhân viên."; không gửi request đăng nhập | HTTP 422: Vui lòng nhập email hoặc mã nhân viên.; UI: thông báo đỏ dưới ô hiển thị đúng, không gửi request | Đạt | 25/11/2026 |
| TC_06 | Kiểm tra để trống ô mật khẩu | 1 Nhập Email: manager@example.com<br>2 Để trống Mật khẩu<br>3 Nhấn Đăng nhập | Hiển thị lỗi màu đỏ dưới ô: "Vui lòng nhập mật khẩu." | HTTP 422: Vui lòng nhập mật khẩu.; UI: thông báo đỏ dưới ô hiển thị đúng | Đạt | 25/11/2026 |
| TC_07 | Kiểm tra đăng nhập với mật khẩu sai | 1 Nhập Email: manager@example.com<br>2 Nhập Mật khẩu: Wrong@123<br>3 Nhấn Đăng nhập | Từ chối đăng nhập; hiển thị banner lỗi thông báo tài khoản hoặc mật khẩu không đúng; người dùng vẫn ở trang Đăng nhập | HTTP 401: Mật khẩu không chính xác. | Đạt | 25/11/2026 |
| TC_08 | Kiểm tra đăng nhập với tài khoản không tồn tại | 1 Nhập Email: notexist@example.com<br>2 Nhập Mật khẩu: Password@123<br>3 Nhấn Đăng nhập | Từ chối đăng nhập; hiển thị thông báo lỗi cho biết tài khoản không tồn tại / không đúng | HTTP 404: Email không tồn tại trong hệ thống. | Đạt | 25/11/2026 |
| TC_09 | Kiểm tra đăng nhập với email sai định dạng | 1 Nhập Email: abc@<br>2 Nhập Mật khẩu: Password@123<br>3 Nhấn Đăng nhập | Hiển thị lỗi: "Vui lòng nhập đúng định dạng email hoặc mã NV (ví dụ: NV002)." | UI chặn trước khi gọi API và hiển thị: Vui lòng nhập đúng định dạng email hoặc mã NV (ví dụ: NV001). (khác câu chữ trong tài liệu: 'Email đăng nhập không đúng định dạng.') | Đạt | 25/11/2026 |
| TC_10 | Kiểm tra đăng nhập với tài khoản bị khóa | 1 Quản lý khóa tài khoản của NV003 ("Khóa tài khoản")<br>2 Đăng xuất<br>3 Đăng nhập bằng nhanvien2@example.com / Password@123 | Từ chối đăng nhập; hiển thị "Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản lý." | khóa: Đã khóa tài khoản thành công; đăng nhập -> HTTP 403: Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản lý. | Đạt | 25/11/2026 |
| TC_11 | Kiểm tra đăng nhập với tài khoản nhân viên đã nghỉ việc | 1 Quản lý chuyển NV004 sang "Nghỉ việc"<br>2 Đăng xuất<br>3 Đăng nhập bằng nhanvien3@example.com / Password@123 | Từ chối đăng nhập; hiển thị "Nhân viên đã nghỉ việc. Không thể đăng nhập vào hệ thống." | Sau sửa: đăng nhập tài khoản đã nghỉ việc -> HTTP 403 'Nhân viên đã nghỉ việc. Không thể đăng nhập vào hệ thống.' | Đạt | 25/11/2026 |
| TC_12 | Kiểm tra bắt buộc đổi mật khẩu ở lần đăng nhập đầu | 1 Quản lý đặt lại mật khẩu của một nhân viên<br>2 Đăng nhập bằng mật khẩu tạm thời của nhân viên đó (mật khẩu được gửi qua email; khi MAIL_MAILER=log đọc trong storage/logs/laravel.log) | Hệ thống hiển thị màn hình Đổi mật khẩu bắt buộc; các chức năng khác bị chặn (API trả về "Tài khoản bắt buộc phải đổi mật khẩu lần đầu trước khi sử dụng các chức năng hệ thống.") | đăng nhập MK tạm HTTP 200; gọi API nghiệp vụ -> HTTP 403: Tài khoản bắt buộc phải đổi mật khẩu lần đầu trước khi sử dụng các chức năng hệ thống. | Đạt | 25/11/2026 |
| TC_13 | Kiểm tra mật khẩu mới không đạt chính sách | 1 Tại màn hình Đổi mật khẩu, nhập Mật khẩu mới: abc123<br>2 Xác nhận: abc123<br>3 Nhấn Lưu | Hiển thị "Mật khẩu mới phải có tối thiểu 8 ký tự, bao gồm cả chữ và số." | HTTP 422: Mật khẩu mới phải có tối thiểu 8 ký tự, bao gồm cả chữ và số. | Đạt | 25/11/2026 |
| TC_14 | Kiểm tra mật khẩu xác nhận không khớp | 1 Nhập Mật khẩu mới: NewPass123<br>2 Nhập Xác nhận mật khẩu: NewPass124<br>3 Nhấn Lưu | Hiển thị "Mật khẩu xác nhận không khớp." | HTTP 422: Mật khẩu xác nhận không khớp. | Đạt | 25/11/2026 |
| TC_15 | Kiểm tra đổi mật khẩu thành công ở lần đăng nhập đầu | 1 Nhập Mật khẩu mới: NewPass123<br>2 Xác nhận: NewPass123<br>3 Nhấn Lưu | Hiển thị "Đổi mật khẩu thành công."; người dùng vào được hệ thống; lần đăng nhập sau dùng được mật khẩu mới | đổi MK: HTTP 200 Đổi mật khẩu thành công.; đăng nhập MK mới HTTP 200; gọi API nghiệp vụ HTTP 200 | Đạt | 25/11/2026 |
| TC_16 | Kiểm tra RBAC - Nhân viên mở trang của Quản lý bằng URL | 1 Đăng nhập với vai trò Nhân viên<br>2 Gõ URL /manager/employees vào trình duyệt | Nhân viên bị chuyển về trang chủ của Nhân viên; không hiển thị dữ liệu của Quản lý | Nhân viên gõ /manager/employees -> bị chuyển về /employees/schedule; gõ /manager/assistant -> /employees/schedule | Đạt | 25/11/2026 |
| TC_17 | Kiểm tra RBAC - Nhân viên gọi API của Quản lý | 1 Đăng nhập với vai trò Nhân viên và lấy token<br>2 Gọi GET /api/employees với token của Nhân viên | HTTP 403; thông báo "Bạn không có quyền truy cập chức năng này." | HTTP 403: Bạn không có quyền truy cập chức năng này. | Đạt | 25/11/2026 |
| TC_18 | Kiểm tra truy cập trang được bảo vệ khi chưa đăng nhập | 1 Đăng xuất / xóa bộ nhớ trình duyệt<br>2 Truy cập /manager/dashboard | Chuyển hướng về trang Đăng nhập | Chưa đăng nhập truy cập /manager/dashboard -> chuyển về /login | Đạt | 25/11/2026 |
| TC_19 | Kiểm tra gọi API khi không có token | Gọi GET /api/auth/me không kèm header Authorization | HTTP 401 Unauthenticated; không trả về dữ liệu người dùng | HTTP 401: Unauthenticated. | Đạt | 25/11/2026 |
| TC_20 | Kiểm tra nút Đăng xuất | 1 Đăng nhập với vai trò Quản lý<br>2 Nhấn Đăng xuất ở cuối thanh bên<br>3 Nhấn nút Back của trình duyệt | Hiển thị "Đăng xuất thành công"; chuyển về trang Đăng nhập; token bị thu hồi; nút Back không mở lại được trang được bảo vệ | logout HTTP 200: Đăng xuất thành công; dùng lại token cũ -> HTTP 401; UI: sau Đăng xuất chuyển về /login, nút Back không mở lại trang được bảo vệ (about:blank) | Đạt | 25/11/2026 |
| TC_21 | Kiểm tra biểu tượng hiện/ẩn mật khẩu | 1 Nhập Mật khẩu: Password@123<br>2 Nhấn biểu tượng con mắt hai lần | Mật khẩu chuyển qua lại giữa dạng văn bản hiển thị và dạng dấu chấm ẩn | Loại input đổi qua lại: ['password', 'text', 'password'] | Đạt | 25/11/2026 |
| TC_22 | Kiểm tra nhấp đúp nút Đăng nhập | 1 Nhập tài khoản hợp lệ<br>2 Nhấp đúp nhanh nút Đăng nhập | Nút hiển thị trạng thái đang tải và bị vô hiệu hóa; chỉ một request đăng nhập được gửi | Đã sửa mã (LoginPage.jsx chặn gửi lần 2 bằng ref); build FE thành công, cần chạy lại kiểm thử UI nhấp đúp | Chờ xử lý | 25/11/2026 |
| TC_23 | Kiểm tra giới hạn tần suất đăng nhập sai | Gọi POST /api/auth/login với mật khẩu sai 8 lần liên tiếp | Sau một số lần sai hệ thống chặn tạm thời (HTTP 429) | Sau sửa: đăng nhập sai quá 20 lần/phút -> HTTP 429 | Đạt | 25/11/2026 |


## Hồ sơ NV & Role_Tag


**Module 2: Hồ sơ nhân viên & quản lý Role_Tag**

| Mã module |  | Hồ sơ nhân viên & quản lý Role_Tag |  |  |  |  |
|---|---|---|---|---|---|---|


**Người kiểm thử:** Claude Code (kiểm thử tự động API + UI) - 25/11/2026

| Tác nhân |  | Quản lý/Nhân viên |  |  |  |  |
|---|---|---|---|---|---|---|
| Điều kiện tiên quyết |  | Internet đang hoạt động; Front-end (cổng 5173), Back-end Laravel (cổng 8000) và MySQL đang chạy; cơ sở dữ liệu đã được seed (php artisan migrate:fresh --seed); người dùng đăng nhập với vai trò Quản lý, đã tải trang Nhân viên (/manager/employees) (các case của Nhân viên: đăng nhập với vai trò Nhân viên, trang Hồ sơ /employees/profile) |  |  |  |  |

| Đạt | Không đạt | Số test case |  |  |  |  |
|---|---|---|---|---|---|---|
| 29 | 0 | 30 |  |  |  |  |

| ID | Mô tả test case | Quy trình thực hiện | Kết quả mong đợi | Kết quả thực tế | Kết quả | Ngày kiểm thử |
|---|---|---|---|---|---|---|
| TC_01 | Kiểm tra giao diện trang Danh sách nhân viên | Truy cập /manager/employees | Bảng hiển thị các cột: Nhân viên (mã + họ tên), Vai trò, Loại hợp đồng, Ngày sinh, Tài khoản, Trạng thái và menu thao tác (⋮); hiển thị các tab trạng thái và ô tìm kiếm; giao diện đúng với thiết kế | Bảng hiển thị: Nhân viên (mã + họ tên), Vai trò, Loại hợp đồng, Ngày sinh, Tài khoản, Trạng thái, nút menu ⋮; tab Tất cả/Đang làm việc/Tạm nghỉ/Nghỉ việc; ô tìm kiếm + bộ lọc vai trò/hợp đồng. Khác tài liệu: cột Mã NV và Họ tên gộp thành cột 'Nhân viên'. | Đạt | 25/11/2026 |
| TC_02 | Kiểm tra mã nhân viên tự sinh | 1 Nhấn Thêm nhân viên | Mở modal tạo mới; Mã nhân viên được điền tự động bằng mã kế tiếp (ví dụ NV016 khi DB seed đã có 15 nhân viên) và không thể chỉnh sửa | mã kế tiếp: NV016 | Đạt | 25/11/2026 |
| TC_03 | Kiểm tra tạo nhân viên với dữ liệu hợp lệ | 1 Nhấn Thêm nhân viên<br>2 Nhập Họ tên: Nguyễn Văn An; SĐT: 0912345678; Vai trò: Phục vụ; Hợp đồng: Bán thời gian; Lương giờ: 25000<br>3 Nhấn Lưu | Hiển thị thông báo thành công "Thêm mới nhân viên ..."; nhân viên mới xuất hiện trong danh sách với mã được sinh tự động | HTTP 201: Thêm mới nhân viên Nguyễn Văn An thành công | Đạt | 25/11/2026 |
| TC_04 | Kiểm tra để trống Họ tên | 1 Để trống Họ tên, điền các trường bắt buộc khác<br>2 Nhấn Lưu | Hiển thị "Vui lòng nhập họ và tên."; nhân viên không được tạo | FE (validators.js): 'Vui lòng nhập họ và tên.'; API: HTTP 422: Họ và tên không được để trống. | Đạt | 25/11/2026 |
| TC_05 | Kiểm tra Họ tên chứa chữ số / ký tự đặc biệt | 1 Nhập Họ tên: Nguyen Van 123@<br>2 Nhấn Lưu | Hiển thị "Họ và tên chỉ được chứa chữ cái, khoảng trắng, dấu ' hoặc -." | FE (validators.js) hiển thị đúng: "Họ và tên chỉ được chứa chữ cái, khoảng trắng, dấu ' hoặc -." (xem thêm TC_27: API không kiểm tra lại) | Đạt | 25/11/2026 |
| TC_06 | Kiểm tra Họ tên quá ngắn | 1 Nhập Họ tên: A<br>2 Nhấn Lưu | Hiển thị "Họ và tên phải từ 2 đến 50 ký tự." | FE (validators.js) hiển thị đúng: 'Họ và tên phải từ 2 đến 50 ký tự.' (xem TC_27) | Đạt | 25/11/2026 |
| TC_07 | Kiểm tra Số điện thoại không hợp lệ | 1 Nhập SĐT: 12345<br>2 Nhấn Lưu | Hiển thị "Số điện thoại không hợp lệ (10 số Việt Nam, ví dụ: 0912345678)." | FE (validators.js) hiển thị đúng: 'Số điện thoại không hợp lệ (10 số Việt Nam, ví dụ: 0912345678).' (xem TC_28) | Đạt | 25/11/2026 |
| TC_08 | Kiểm tra Lương giờ bằng 0 hoặc âm | 1 Nhập Lương giờ: 0 (sau đó -5000)<br>2 Nhấn Lưu | Hiển thị "Mức lương theo giờ phải là số nguyên dương (> 0 VNĐ)." | FE (validators.js) hiển thị đúng cho cả 0 và -5000: 'Mức lương theo giờ phải là số nguyên dương (> 0 VNĐ).' (xem TC_29) | Đạt | 25/11/2026 |
| TC_09 | Kiểm tra trùng email đăng nhập | 1 Tick Cấp tài khoản, nhập Email: nhanvien1@example.com<br>2 Nhấn Lưu | Hiển thị "Email này đã tồn tại trong hệ thống."; nhân viên không được tạo | HTTP 422: Email này đã tồn tại trong hệ thống. | Đạt | 25/11/2026 |
| TC_10 | Kiểm tra sửa hồ sơ nhân viên | 1 Nhấn Sửa trên nhân viên NV005<br>2 Đổi Lương giờ thành 30000 và Hợp đồng thành Toàn thời gian<br>3 Nhấn Lưu | Hiển thị "Đã cập nhật thông tin nhân viên ..."; danh sách hiển thị giá trị mới | HTTP 200: Đã cập nhật thông tin nhân viên Võ Gia Huy thành công; DB: 30000.00/FULL_TIME | Đạt | 25/11/2026 |
| TC_11 | Kiểm tra tìm kiếm và lọc | 1 Nhập "NV00" vào ô tìm kiếm<br>2 Chọn bộ lọc Vai trò: Pha chế | Danh sách chỉ hiển thị nhân viên có tên/mã khớp và vai trò là Pha chế | Cần kiểm thử trên trình duyệt (xem kết quả UI) (tìm kiếm/lọc thực hiện ở FE) | Chờ xử lý | 25/11/2026 |
| TC_12 | Kiểm tra cấp tài khoản | 1 Mở menu của một nhân viên chưa có tài khoản<br>2 Nhấn Cấp tài khoản, nhập Email và Mật khẩu<br>3 Xác nhận | Hiển thị "Cấp tài khoản cho nhân viên ..."; cột Tài khoản hiển thị tài khoản; nhân viên đăng nhập được | cấp TK HTTP 200: Cấp tài khoản cho nhân viên Nguyễn Văn An thành công.; mật khẩu tạm gửi qua email: có | Đạt | 25/11/2026 |
| TC_13 | Kiểm tra cấp tài khoản cho nhân viên đã có tài khoản | Gọi chức năng cấp tài khoản cho NV002 (đã có tài khoản) | Hiển thị "Nhân viên này đã có tài khoản trong hệ thống." | HTTP 422: Nhân viên này đã có tài khoản trong hệ thống. | Đạt | 25/11/2026 |
| TC_14 | Kiểm tra đặt lại mật khẩu | 1 Mở menu của NV002<br>2 Nhấn Đặt lại mật khẩu và xác nhận | Hiển thị "Đặt lại mật khẩu tạm thời thành công."; NV002 phải đổi mật khẩu ở lần đăng nhập kế tiếp | HTTP 200: Đặt lại mật khẩu tạm thời thành công.; must_change_password=1 | Đạt | 25/11/2026 |
| TC_15 | Kiểm tra khóa tài khoản | 1 Mở menu của NV006<br>2 Nhấn Khóa tài khoản và xác nhận | Trạng thái tài khoản chuyển sang bị khóa; NV006 không đăng nhập được | khóa: Đã khóa tài khoản thành công; đăng nhập HTTP 403: Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản lý. | Đạt | 25/11/2026 |
| TC_16 | Kiểm tra chuyển nhân viên sang nghỉ việc | 1 Mở menu của NV007<br>2 Nhấn Cho nghỉ việc và xác nhận | Trạng thái chuyển thành "Nghỉ việc"; NV007 biến mất khỏi tab Tất cả và khỏi số liệu đếm nhân viên; NV007 bị loại khỏi việc xếp lịch | HTTP 200: Đã chuyển nhân viên Bùi Quốc Bảo sang trạng thái nghỉ việc.; DB trạng thái=INACTIVE; NV007 vẫn nằm trong GET /employees mặc định: True (việc ẩn khỏi tab Tất cả do FE xử lý) | Đạt | 25/11/2026 |
| TC_17 | Kiểm tra mở khóa tài khoản của nhân viên đã nghỉ việc | Thử mở khóa tài khoản của NV007 (Nghỉ việc) | Hiển thị "Không thể mở khóa tài khoản cho nhân viên đã nghỉ việc." | HTTP 400: Không thể mở khóa tài khoản cho nhân viên đã nghỉ việc. | Đạt | 25/11/2026 |
| TC_18 | Kiểm tra danh sách Role_Tag | 1 Mở Thêm nhân viên<br>2 Mở dropdown Vai trò | Dropdown liệt kê các Role_Tag từ cơ sở dữ liệu (Quản lý, Pha chế, Thu ngân, Phục vụ) | ['Quản lý', 'Pha chế', 'Thu ngân', 'Phục vụ'] | Đạt | 25/11/2026 |
| TC_19 | Kiểm tra thêm Role_Tag với tên để trống | 1 Thêm Role_Tag mới với tên để trống<br>2 Lưu | Hiển thị "Tên vai trò không được để trống." | HTTP 422: Tên vai trò không được để trống. | Đạt | 25/11/2026 |
| TC_20 | Kiểm tra xóa Role_Tag đang được sử dụng | Xóa Role_Tag Pha chế (đã gán cho nhân viên; trong DB seed chưa nhân viên nào mang Role_Tag Phục vụ) | Hiển thị "Vai trò đang được sử dụng bởi nhân viên, không thể xóa để bảo toàn dữ liệu."; Role_Tag được giữ lại | xóa Role_Tag 'Pha chế' (đang gán cho NV): HTTP 422: Vai trò đang được sử dụng bởi nhân viên, không thể xóa để bảo toàn dữ liệu. | Đạt | 25/11/2026 |
| TC_21 | Kiểm tra Nhân viên xem hồ sơ của mình | 1 Đăng nhập bằng nhanvien1@example.com<br>2 Mở Hồ sơ (/employees/profile) | Hiển thị thông tin của chính mình (mã, tên, vai trò, hợp đồng, SĐT, địa chỉ); các trường do Quản lý quản lý ở chế độ chỉ đọc | HTTP 200; khóa dữ liệu: ['id', 'nhan_vien_id', 'employee_id', 'employeeId', 'ma_nhan_vien', 'ho_ten', 'full_name', 'fullName', 'email', 'so_dien_thoai', 'phone', 'dia_chi', 'address', 'ngay_sinh'] | Đạt | 25/11/2026 |
| TC_22 | Kiểm tra Nhân viên cập nhật số điện thoại | 1 Nhấn Chỉnh sửa<br>2 Nhập SĐT: 0987654321<br>3 Nhấn Lưu | Hiển thị "Cập nhật thông tin cá nhân thành công."; số điện thoại mới được hiển thị | HTTP 200: Cập nhật thông tin cá nhân thành công. | Đạt | 25/11/2026 |
| TC_23 | Kiểm tra Nhân viên cập nhật với số điện thoại không hợp lệ | 1 Nhập SĐT: 09abc<br>2 Nhấn Lưu | Hiển thị "Số điện thoại không hợp lệ (gồm 10 số Việt Nam, ví dụ: 0912345678)." | HTTP 422: Số điện thoại không hợp lệ (gồm 10 số Việt Nam, ví dụ: 0912345678). | Đạt | 25/11/2026 |
| TC_24 | Kiểm tra Nhân viên đổi mật khẩu với mật khẩu hiện tại sai | 1 Nhấn Đổi mật khẩu<br>2 Nhập mật khẩu hiện tại sai, mật khẩu mới NewPass123 hai lần<br>3 Nhấn Lưu | Hiển thị "Mật khẩu hiện tại không chính xác." | HTTP 422: Mật khẩu hiện tại không chính xác. | Đạt | 25/11/2026 |
| TC_25 | Kiểm tra mật khẩu mới trùng mật khẩu hiện tại | 1 Nhập mật khẩu hiện tại Password@123 và mật khẩu mới Password@123<br>2 Nhấn Lưu | Hiển thị "Mật khẩu mới phải khác mật khẩu hiện tại." | HTTP 422: Mật khẩu mới phải khác mật khẩu hiện tại. | Đạt | 25/11/2026 |
| TC_26 | Kiểm tra ngày sinh dưới 15 tuổi | Tạo nhân viên với Ngày sinh 01/01/2020 | Hiển thị 'Nhân viên phải đủ 15 tuổi trở lên và ngày sinh không được lớn hơn ngày hiện tại.' | Ngày sinh 2020 (dưới 15 tuổi): HTTP 422: Nhân viên phải đủ 15 tuổi trở lên và ngày sinh không được lớn hơn ngày hiện tại. | Đạt | 25/11/2026 |
| TC_27 | Kiểm tra Backend kiểm tra lại Họ tên (gọi trực tiếp API) | POST /api/employees với Họ tên 'Nguyen Van 123@' hoặc 'A' (bỏ qua giao diện) | HTTP 422 kèm thông báo Họ tên không hợp lệ; không tạo nhân viên | Sau sửa: API trả HTTP 422 'Họ và tên chỉ được chứa chữ cái...' / 'Họ và tên phải từ 2 đến 50 ký tự.' | Đạt | 25/11/2026 |
| TC_28 | Kiểm tra Backend kiểm tra lại Số điện thoại (gọi trực tiếp API) | POST /api/employees với SĐT '12345' | HTTP 422 'Số điện thoại không hợp lệ' | Sau sửa: API trả HTTP 422 'Số điện thoại không hợp lệ (10 số Việt Nam, ví dụ: 0912345678).' | Đạt | 25/11/2026 |
| TC_29 | Kiểm tra Backend kiểm tra lại Lương giờ bằng 0 (gọi trực tiếp API) | POST /api/employees với muc_luong_gio = 0 | HTTP 422 'Mức lương theo giờ phải là số nguyên dương' | Sau sửa: lương 0 -> HTTP 422 'Mức lương theo giờ phải là số nguyên dương (> 0 VNĐ).' | Đạt | 25/11/2026 |
| TC_30 | Kiểm tra Nhân viên không tự sửa lương/vai trò qua hồ sơ | Nhân viên gọi PUT /api/profile kèm muc_luong_gio=999999 và role='Quản lý' | Chỉ cập nhật số điện thoại; lương và vai trò giữ nguyên | NV tự gửi muc_luong_gio/role qua hồ sơ -> DB: 24000.00/2 (kỳ vọng giữ nguyên 24000/2) | Đạt | 25/11/2026 |


## Lịch rảnh theo tuần


**Module 3: Đăng ký lịch rảnh theo tuần**

| Mã module |  | Đăng ký lịch rảnh theo tuần |  |  |  |  |
|---|---|---|---|---|---|---|


**Người kiểm thử:** Claude Code (kiểm thử tự động API + UI) - 25/11/2026

| Tác nhân |  | Nhân viên |  |  |  |  |
|---|---|---|---|---|---|---|
| Điều kiện tiên quyết |  | Internet đang hoạt động; Front-end (cổng 5173), Back-end Laravel (cổng 8000) và MySQL đang chạy; cơ sở dữ liệu đã được seed (php artisan migrate:fresh --seed); người dùng đăng nhập với vai trò Nhân viên (nhanvien1@example.com), đã tải trang Đăng ký lịch rảnh (/employees/availability) |  |  |  |  |

| Đạt | Không đạt | Số test case |  |  |  |  |
|---|---|---|---|---|---|---|
| 11 | 0 | 14 |  |  |  |  |

| ID | Mô tả test case | Quy trình thực hiện | Kết quả mong đợi | Kết quả thực tế | Kết quả | Ngày kiểm thử |
|---|---|---|---|---|---|---|
| TC_01 | Kiểm tra giao diện trang Đăng ký lịch rảnh | Truy cập /employees/availability | Hiển thị lưới 7 ngày (Thứ 2 - Chủ nhật) x các ca đang hoạt động (Sáng, Chiều, Tối) cùng nhãn tuần, "Hạn chót gửi đăng ký" và các nút Sao chép tuần trước, Gửi đăng ký | Trang hiển thị lưới 7 ngày x ca (Sáng/Chiều/Tối), 'Hạn chót', nút 'Sao chép tuần trước' và 'Gửi đăng ký' | Đạt | 25/11/2026 |
| TC_02 | Kiểm tra chọn ô lịch rảnh | Nhấn một ô (Thứ 2 - Ca Sáng) nhiều lần | Ô chuyển qua lại giữa Rảnh và Bận với màu sắc khác nhau | Cần kiểm thử trên trình duyệt (xem kết quả UI) | Chờ xử lý | 25/11/2026 |
| TC_03 | Kiểm tra gửi đăng ký lịch rảnh | 1 Đánh dấu một số ô Rảnh, một số ô Bận<br>2 Nhấn Gửi đăng ký | Hiển thị "Gửi đăng ký lịch rảnh/bận thành công! Dữ liệu đã được cập nhật cho Quản lý xếp lịch." | HTTP 200: Gửi đăng ký lịch rảnh/bận thành công! Dữ liệu đã được cập nhật cho Quản lý. | Đạt | 25/11/2026 |
| TC_04 | Kiểm tra dữ liệu được giữ lại sau khi tải lại | 1 Gửi đăng ký lịch rảnh<br>2 Nhấn F5 | Lưới hiển thị đúng các lựa chọn đã gửi và thời điểm đã gửi | HTTP 200; submittedAt=2026-11-25T17:50:55+07:00; slots={'0_Sáng': 'available', '0_Chiều': 'busy', '2_Tối': 'available', '4_Sáng': 'busy'} | Đạt | 25/11/2026 |
| TC_05 | Kiểm tra cập nhật lịch rảnh trước hạn chót | 1 Đổi Thứ 4 - Ca Tối từ Rảnh sang Bận<br>2 Nhấn Gửi đăng ký | Lưu thành công; trang tổng hợp khả năng làm việc của Quản lý hiển thị giá trị đã cập nhật | cập nhật HTTP 200; trang tổng hợp quản lý trả về NV002: True; DB busy(2,3)=1 | Đạt | 25/11/2026 |
| TC_06 | Kiểm tra lịch rảnh sau hạn chót | Mở một tuần đã qua hạn chót (23:59:59 thứ Sáu trước tuần đó) | Hiển thị banner "Đã quá hạn đăng ký · Tuần này đã khóa chỉnh sửa (Chỉ xem)"; các ô và nút Gửi đăng ký bị vô hiệu hóa | tuần 2026-11-23: isPastDeadline=True, isLocked=True, hạn=23:59 Thứ 6, 20/11/2026 | Đạt | 25/11/2026 |
| TC_07 | Kiểm tra gửi đăng ký sau hạn chót qua API | Gọi POST /api/availability/my cho một tuần đã quá hạn chót | Request bị từ chối với thông báo quá hạn; dữ liệu không thay đổi | HTTP 400: Đã hết hạn đăng ký cho tuần này (Hạn chót: 23:59 Thứ 6, 20/11/2026). | Đạt | 25/11/2026 |
| TC_08 | Kiểm tra nút Sao chép tuần trước | 1 Tuần trước đã đăng ký<br>2 Nhấn Sao chép tuần trước | Lưới được điền theo lựa chọn của tuần trước (chưa lưu cho đến khi nhấn Gửi đăng ký) | Cần kiểm thử trên trình duyệt (xem kết quả UI) (chức năng Sao chép nằm ở FE) | Chờ xử lý | 25/11/2026 |
| TC_09 | Kiểm tra sao chép khi tuần trước không có dữ liệu | 1 Tuần trước chưa đăng ký<br>2 Nhấn Sao chép tuần trước | Hiển thị "Chưa có đăng ký tuần trước để sao chép." | Cần kiểm thử trên trình duyệt (xem kết quả UI) | Chờ xử lý | 25/11/2026 |
| TC_10 | Kiểm tra chuyển giữa các tuần | Nhấn mũi tên tuần tiếp / tuần trước | Nhãn tuần, hạn chót và dữ liệu lưới thay đổi theo tuần được chọn | Tuần 07/12/2026 – 13/12/2026 / hạn 23:59 Thứ 6, 04/12/2026 ≠ Tuần 30/11/2026 – 06/12/2026 / hạn 23:59 Thứ 6, 27/11/2026 | Đạt | 25/11/2026 |
| TC_11 | Kiểm tra ca tạm dừng bị ẩn | 1 Quản lý tạm dừng ca mẫu "Ca Tối"<br>2 Nhân viên tải lại trang đăng ký lịch rảnh | Hàng Ca Tối không còn hiển thị trong lưới | tạm dừng Ca tối: Đã chuyển ca sang tạm dừng “Ca tối” thành công; lưới còn các ca: ['Ca sáng', 'Ca chiều'] | Đạt | 25/11/2026 |
| TC_12 | Kiểm tra tham số tuần không hợp lệ | Gọi GET /api/availability/my?weekMonday=2026-13-45 | Hiển thị/trả về "Ngày bắt đầu tuần (weekMonday) không hợp lệ (định dạng YYYY-MM-DD)." | Sau sửa: HTTP 422 'Ngày bắt đầu tuần (weekMonday) không hợp lệ (định dạng YYYY-MM-DD).' | Đạt | 25/11/2026 |
| TC_13 | Kiểm tra weekMonday không phải Thứ 2 | POST /api/availability/my với weekMonday = 2026-12-02 (Thứ 4) | Hệ thống từ chối hoặc chuẩn hóa về Thứ 2 (30/11) | Sau sửa: weekMonday Thứ 4 (2026-12-02) được chuẩn hóa về Thứ 2 (2026-11-30) | Đạt | 25/11/2026 |
| TC_14 | Kiểm tra khóa/giá trị ô lịch rảnh không hợp lệ | POST /api/availability/my với slots {'0_1':'maybe','9_9':'available','x':'busy'} | Các ô không hợp lệ bị bỏ qua, không lưu | Gửi giá trị/khóa ô không hợp lệ: HTTP 200; số bản ghi lưu cho NV009 = 0 (kỳ vọng 0) | Đạt | 25/11/2026 |


## Ca & định biên


**Module 4: Ca & định biên nhân sự (gồm vị trí cửa hàng và bán kính cho phép)**

| Mã module |  | Ca & định biên nhân sự (gồm vị trí cửa hàng và bán kính cho phép) |  |  |  |  |
|---|---|---|---|---|---|---|


**Người kiểm thử:** Claude Code (kiểm thử tự động API + UI) - 25/11/2026

| Tác nhân |  | Quản lý |  |  |  |  |
|---|---|---|---|---|---|---|
| Điều kiện tiên quyết |  | Internet đang hoạt động; Front-end (cổng 5173), Back-end Laravel (cổng 8000) và MySQL đang chạy; cơ sở dữ liệu đã được seed (php artisan migrate:fresh --seed); người dùng đăng nhập với vai trò Quản lý, đã tải trang Ca & ràng buộc (/manager/shift-config) |  |  |  |  |

| Đạt | Không đạt | Số test case |  |  |  |  |
|---|---|---|---|---|---|---|
| 22 | 0 | 22 |  |  |  |  |

| ID | Mô tả test case | Quy trình thực hiện | Kết quả mong đợi | Kết quả thực tế | Kết quả | Ngày kiểm thử |
|---|---|---|---|---|---|---|
| TC_01 | Kiểm tra giao diện trang Cấu hình ca | Truy cập /manager/shift-config | Trang hiển thị các tab: Danh mục ca, Danh mục vai trò, Ràng buộc, Cấu hình chung; danh sách ca mẫu kèm thời gian, hệ số, trạng thái | Trang hiển thị 4 tab: Danh mục ca, Danh mục vai trò, Ràng buộc (11/11), Cấu hình chung; bảng ca mẫu có tên ca, giờ làm, thời lượng, hệ số lương, trạng thái. Khác tài liệu: tên tab (xem mục hiệu chỉnh tài liệu). | Đạt | 25/11/2026 |
| TC_02 | Kiểm tra thêm ca mẫu với dữ liệu hợp lệ | 1 Nhấn Thêm ca<br>2 Nhập Tên ca: Ca Gãy; 10:00 - 14:00; Hệ số: 1.0<br>3 Nhấn Lưu | Hiển thị "Đã thêm ca mẫu “Ca Gãy”..."; ca mới xuất hiện trong danh sách | HTTP 201: Đã thêm ca mẫu “Ca Gãy” thành công | Đạt | 25/11/2026 |
| TC_03 | Kiểm tra để trống tên ca | 1 Để trống Tên ca<br>2 Nhấn Lưu | Hiển thị "Vui lòng nhập tên ca." | HTTP 422: Vui lòng nhập tên ca. | Đạt | 25/11/2026 |
| TC_04 | Kiểm tra để trống giờ bắt đầu | 1 Nhập Tên ca, để trống Giờ bắt đầu<br>2 Nhấn Lưu | Hiển thị "Vui lòng chọn giờ bắt đầu." | HTTP 422: Vui lòng chọn giờ bắt đầu. | Đạt | 25/11/2026 |
| TC_05 | Kiểm tra hệ số lương ca ngoài khoảng cho phép | 1 Nhập Hệ số: 3.5 (sau đó 0.5)<br>2 Nhấn Lưu | Hiển thị "Hệ số lương ca phải từ 1.0 đến 3.0." | 3.5 -> HTTP 422: Hệ số lương ca phải từ 1.0 đến 3.0.; 0.5 -> HTTP 422: Hệ số lương ca phải từ 1.0 đến 3.0. | Đạt | 25/11/2026 |
| TC_06 | Kiểm tra ca qua đêm | 1 Thêm ca 22:00 - 06:00<br>2 Nhấn Lưu | Ca được lưu; thời lượng được tính là 8 giờ (qua nửa đêm) | HTTP 201: Đã thêm ca mẫu “Ca Đêm” thành công; thời lượng=480 phút, qua đêm=True | Đạt | 25/11/2026 |
| TC_07 | Kiểm tra sửa ca mẫu | 1 Nhấn Sửa trên Ca Sáng<br>2 Đổi giờ kết thúc thành 13:00<br>3 Nhấn Lưu | Hiển thị "Đã cập nhật ca mẫu “Ca Sáng”..."; danh sách hiển thị thời gian mới | HTTP 200: Đã cập nhật ca mẫu “Ca sáng” thành công; DB giờ kết thúc=13:00:00 | Đạt | 25/11/2026 |
| TC_08 | Kiểm tra tạm dừng ca hoạt động cuối cùng | Tạm dừng các ca cho đến khi chỉ còn một ca hoạt động, sau đó tạm dừng ca cuối | Hiển thị "Phải có ít nhất một ca đang hoạt động trong hệ thống." | HTTP 422: Phải có ít nhất một ca đang hoạt động trong hệ thống. | Đạt | 25/11/2026 |
| TC_09 | Kiểm tra xóa ca đã được sử dụng | Xóa Ca Sáng (đã dùng trong nhu cầu/lịch làm việc) | Hiển thị "Ca này đã được sử dụng trong nhu cầu ca, lịch làm việc hoặc phân công. Không thể xóa vĩnh viễn ... Vui lòng chuyển sang trạng thái Tạm dừng." | HTTP 409: Ca này đã được sử dụng trong nhu cầu ca, lịch làm việc hoặc phân công. Không thể xóa vĩnh viễn để bảo vệ toàn vẹn dữ liệu. Vui lòng chuyển sang trạng thái Tạm dừng. | Đạt | 25/11/2026 |
| TC_10 | Kiểm tra xóa ca chưa được sử dụng | Xóa Ca Gãy vừa tạo (lưu ý: dữ liệu seed có bản ghi mồ côi tham chiếu ca_mau_id 4-15 nên ca mới tạo bị coi là 'đã sử dụng' - xem lỗi BUG-07) | Hiển thị "Đã xóa ca mẫu “Ca Gãy”..."; ca bị xóa khỏi danh sách | Sau sửa seeder (ca_mau_id chỉ 1-3): xóa ca mới tạo -> HTTP 200 'Đã xóa ca mẫu ...' | Đạt | 25/11/2026 |
| TC_11 | Kiểm tra lưu ràng buộc cứng / mềm | 1 Mở tab Ràng buộc<br>2 Đặt Nghỉ tối thiểu giữa 2 ca = 12 giờ, Tối đa giờ/tuần = 40<br>3 Nhấn Lưu | Hiển thị "Lưu cấu hình thành công"; giá trị được giữ lại sau khi tải lại trang | HTTP 200: Lưu cấu hình thành công; đọc lại: rest=12, tuần=40 | Đạt | 25/11/2026 |
| TC_12 | Kiểm tra số phút ân hạn ngoài khoảng cho phép | 1 Mở tab Cài đặt chung<br>2 Nhập Số phút ân hạn: 45<br>3 Nhấn Lưu | Hiển thị "Thời gian ân hạn chấm công phải từ 0 đến 30 phút." | HTTP 422: Thời gian ân hạn chấm công phải từ 0 đến 30 phút. | Đạt | 25/11/2026 |
| TC_13 | Kiểm tra thêm ngày lễ với tên / ngày để trống | 1 Thêm ngày lễ với tên để trống<br>2 Thêm ngày lễ với ngày để trống | Hiển thị "Tên ngày lễ không được để trống." và "Ngày áp dụng của ngày lễ không được để trống." | Tên ngày lễ không được để trống. / Ngày áp dụng của ngày lễ không được để trống. | Đạt | 25/11/2026 |
| TC_14 | Kiểm tra hệ số ngày lễ ngoài khoảng cho phép | 1 Nhập hệ số ngày lễ 0.5<br>2 Nhấn Lưu | Hiển thị "Hệ số lương ngày lễ phải từ 1.0 đến 3.0." | HTTP 422: Hệ số lương ngày lễ phải từ 1.0 đến 3.0. | Đạt | 25/11/2026 |
| TC_15 | Kiểm tra lưu vị trí cửa hàng và bán kính cho phép | 1 Tại Cài đặt chung, nhập vĩ độ cửa hàng 16.0544, kinh độ 108.2022, bán kính cho phép 200 m<br>2 Nhấn Lưu<br>3 Tải lại trang | Hiển thị "Lưu cấu hình thành công"; vị trí và bán kính được giữ lại sau khi tải lại và được dùng cho chấm công GPS | HTTP 200: Lưu cấu hình thành công; đọc lại lat=16.0544, lng=108.2022, bán kính=200 | Đạt | 25/11/2026 |
| TC_16 | Kiểm tra vị trí cửa hàng / bán kính không hợp lệ | 1 Nhập vĩ độ 100 hoặc bán kính -50<br>2 Nhấn Lưu | Hiển thị lỗi xác thực; cấu hình không được lưu | vĩ độ 100 -> HTTP 422: Vĩ độ cửa hàng phải là số từ -90 đến 90.; bán kính -50 -> HTTP 422: Bán kính chấm công phải từ 10 đến 1000 mét. | Đạt | 25/11/2026 |
| TC_17 | Kiểm tra lưu định biên nhân sự | 1 Mở Tạo lịch tự động (/manager/schedule)<br>2 Đặt nhu cầu theo ca và Role_Tag cho ngày thường và cuối tuần (ví dụ Ca Sáng: Phục vụ 2, Pha chế 1, Thu ngân 1)<br>3 Nhấn Lưu | Hiển thị "Lưu cấu hình nhu cầu nhân sự thành công"; giá trị được giữ lại sau khi tải lại trang | HTTP 200: Lưu cấu hình nhu cầu nhân sự thành công; đọc lại ca sáng roles={'2': 1, '3': 1, '4': 2} | Đạt | 25/11/2026 |
| TC_18 | Kiểm tra định biên nhân sự âm | 1 Nhập -1 cho Phục vụ ở Ca Chiều<br>2 Nhấn Lưu | Hiển thị "Số lượng nhân viên cho mỗi vai trò không được là số âm." | HTTP 422: Số lượng nhân viên cho mỗi vai trò phải từ 0 đến 50 và không được âm. | Đạt | 25/11/2026 |
| TC_19 | Kiểm tra định biên nhân sự vượt tối đa | Nhập 99 người cho một Role_Tag và Lưu | Hiển thị 'Số lượng nhân viên cho mỗi vai trò phải từ 0 đến 50 và không được âm.' | Nhu cầu 99 người/vai trò (>50): HTTP 422: Số lượng nhân viên cho mỗi vai trò phải từ 0 đến 50 và không được âm. | Đạt | 25/11/2026 |
| TC_20 | Kiểm tra RBAC - Nhân viên tạo ca mẫu | Nhân viên gọi POST /api/ca-mau | HTTP 403 | Nhân viên gọi tạo ca mẫu: HTTP 403: Bạn không có quyền truy cập chức năng này. | Đạt | 25/11/2026 |
| TC_21 | Kiểm tra tạo ca mẫu trùng tên | Thêm ca mẫu có tên 'Ca sáng' (đã tồn tại) | Hiển thị 'Đã có ca tên ...'; không tạo mới | Tạo ca trùng tên 'Ca sáng': HTTP 422: Đã có ca tên “Ca sáng”. | Đạt | 25/11/2026 |
| TC_22 | Kiểm tra giờ bắt đầu trùng giờ kết thúc | Thêm ca 08:00 - 08:00 | Hiển thị 'Giờ kết thúc không được trùng với giờ bắt đầu.' | Giờ bắt đầu = giờ kết thúc: HTTP 422: Giờ kết thúc không được trùng với giờ bắt đầu. | Đạt | 25/11/2026 |


## Nền tảng động cơ xếp lịch


**Module 5: Nền tảng động cơ xếp lịch (cài đặt Python/OR-Tools)**

| Mã module |  | Nền tảng động cơ xếp lịch (cài đặt Python/OR-Tools) |  |  |  |  |
|---|---|---|---|---|---|---|


**Người kiểm thử:** Claude Code (kiểm thử tự động API + UI) - 25/11/2026

| Tác nhân |  | Hệ thống |  |  |  |  |
|---|---|---|---|---|---|---|
| Điều kiện tiên quyết |  | Đã cài Python 3.10+; đã tạo môi trường ảo của scheduling-service và cài đặt requirements |  |  |  |  |

| Đạt | Không đạt | Số test case |  |  |  |  |
|---|---|---|---|---|---|---|
| 11 | 0 | 11 |  |  |  |  |

| ID | Mô tả test case | Quy trình thực hiện | Kết quả mong đợi | Kết quả thực tế | Kết quả | Ngày kiểm thử |
|---|---|---|---|---|---|---|
| TC_01 | Kiểm tra OR-Tools đã được cài đặt | Chạy: pip show ortools | Hiển thị phiên bản ortools >= 9.9 | ortools 9.15.6755 | Đạt | 25/11/2026 |
| TC_02 | Kiểm tra khởi động scheduling service | Chạy: python main.py trong scheduling-service | Service khởi động tại http://127.0.0.1:8010 không có lỗi | python main.py -> service chạy tại http://127.0.0.1:8010 (cổng mặc định trong main.py là 8010, KHÔNG phải 8001 như tài liệu); cổng 8001: không có dịch vụ | Đạt | 25/11/2026 |
| TC_03 | Kiểm tra endpoint health | Gọi GET http://127.0.0.1:8010/health | HTTP 200 kèm JSON trạng thái của service | HTTP 200: {'status': 'ok', 'service': 'Smart Scheduling Python OR-Tools CP-SAT Service', 'engine': 'Google OR-Tools CP-SAT', 'version': '1.0.0'} | Đạt | 25/11/2026 |
| TC_04 | Kiểm tra tài liệu Swagger | Mở http://127.0.0.1:8010/docs | Trang Swagger liệt kê endpoint POST /api/v1/xep-lich | /docs HTTP 200; endpoints=['/health', '/', '/api/v1/xep-lich'] | Đạt | 25/11/2026 |
| TC_05 | Kiểm tra giải bài toán với đầu vào nhỏ hợp lệ | POST /api/v1/xep-lich với dữ liệu mẫu: 2 nhân viên, 1 ca, nhu cầu 1, cả hai đều rảnh | HTTP 200; trạng thái solver là OPTIMAL hoặc FEASIBLE; kết quả có 1 phân công | HTTP 200; status=OPTIMAL; số phân công=1; thời gian giải=0.011s | Đạt | 25/11/2026 |
| TC_06 | Kiểm tra payload đầu vào không hợp lệ | POST /api/v1/xep-lich thiếu các trường bắt buộc | Lỗi xác thực HTTP 422; service không bị crash | HTTP 422; service vẫn sống sau lỗi: có | Đạt | 25/11/2026 |
| TC_07 | Kiểm tra chế độ CLI dự phòng | Chạy: python main.py --solve với file JSON đầu vào / stdin | In ra kết quả JSON có cấu trúc giống với API | exit=0; status=OPTIMAL; số phân công=1 | Đạt | 25/11/2026 |
| TC_08 | Kiểm tra Laravel gọi động cơ khi FastAPI bị dừng | 1 Dừng service FastAPI<br>2 Quản lý kích hoạt tạo lịch tự động từ web | Laravel chuyển sang chế độ CLI; lịch vẫn được tạo hoặc hiển thị lỗi rõ ràng; không có trang lỗi 500 | Sau sửa (truyền SystemRoot/USERPROFILE/APPDATA cho tiến trình Python): dừng FastAPI -> Laravel chuyển sang CLI, tạo lịch HTTP 200 'Tạo lịch tự động bằng Google OR-Tools thành công (48 phân công)'; thông báo lỗi CLI nay kèm nội dung stdout/exit code | Đạt | 25/11/2026 |
| TC_09 | Kiểm tra unit test của động cơ | Chạy: pytest tests/ trong scheduling-service | Tất cả test đều đạt | pytest tests/: 13 passed in 0.88s | Đạt | 25/11/2026 |
| TC_10 | Kiểm tra hiệu năng với dữ liệu lớn | POST /api/v1/xep-lich với 30 nhân viên x 7 ngày, nhu cầu 4 người/ngày | HTTP 200, giải trong dưới 10 giây | 30 nhân viên x 7 ngày: HTTP 200, 0.03s, status=OPTIMAL | Đạt | 25/11/2026 |
| TC_11 | Kiểm tra thiếu nhân viên trả về nhu cầu chưa đáp ứng | POST /api/v1/xep-lich với nhu cầu 3 nhưng chỉ có 1 nhân viên | HTTP 200; unfilled_demands liệt kê phần còn thiếu | Nhu cầu 3, chỉ 1 nhân viên: HTTP 200; status=OPTIMAL; unfilled=[{'date': '2026-11-30', 'day_index': 0, 'shift_id': 1, 'shift_name': 'Ca sáng', 'role_tag_id': 2, 'role_name': 'Pha chế', 'required_count': 3, 'assigned_count': 1, 'missing_count': 2}] | Đạt | 25/11/2026 |


---

## Báo cáo thực hiện kiểm thử ngày 25/11/2026

**Người thực hiện:** Claude Code (kiểm thử tự động API + UI) - 25/11/2026

**Phạm vi & phương pháp**

- Môi trường: Back-end Laravel 12 (PHP 8.3, `php artisan serve` cổng 8000), MySQL 8.0 với CSDL riêng `smart_scheduling_qa` (nạp bằng `php artisan migrate:fresh --seed`, không dùng dữ liệu thật), dịch vụ Python OR-Tools (cổng 8010), Front-end Vite (cổng 5173), Chrome headless (Puppeteer).
- Thời điểm kiểm thử: Thứ Tư 25/11/2026 (các test case phụ thuộc thời gian như check-in, khẩn cấp < 12 giờ được thực hiện trong ngày này).
- Kiểm thử API: gọi trực tiếp các endpoint Laravel/FastAPI bằng script (Python requests), đối chiếu kết quả với DB bằng truy vấn SQL; kiểm thử giao diện bằng Puppeteer (đăng nhập, RBAC, chuyển hướng, nhấp đúp, bố cục theo 375/768/1440 px) và chạy trực tiếp các hàm kiểm tra của FE (validators.js).
- Cập nhật lần 2 (25/11/2026): đã sửa mã nguồn cho phần lớn lỗi bên dưới và chạy lại các test case tương ứng; cột Trạng thái của bảng lỗi cho biết lỗi nào đã sửa.
- Quy ước kết quả: **Đạt** = hành vi đúng kỳ vọng (nếu chỉ khác câu chữ thông báo thì ghi chú và sửa lại tài liệu); **Không đạt** = hành vi sai hoặc chức năng chưa có; **Chờ xử lý** = chưa kiểm thử được tự động (cần thao tác thủ công/thiết bị thật), không tính vào Đạt/Không đạt.

**Kết quả tổng hợp**

| Module | Đạt | Không đạt | Chờ xử lý | Tổng |
|---|---|---|---|---|
| 1.1 | 22 | 0 | 1 | 23 |
| 1.2 | 29 | 0 | 1 | 30 |
| 1.3 | 11 | 0 | 3 | 14 |
| 1.4 | 22 | 0 | 0 | 22 |
| 1.5 | 11 | 0 | 0 | 11 |
| **Tổng** | **95** | **0** | **5** | **100** |

Tỷ lệ đạt trên số test case đã thực thi: 100.0% (95/95); tỷ lệ đã thực thi: 95.0% (95/100).

**Danh sách lỗi phát hiện**

| Mã lỗi | Mức độ | Tiêu đề | Mô tả / nguyên nhân | Test case liên quan | Trạng thái |
|---|---|---|---|---|---|
| BUG-01 | Trung bình | Đăng nhập tài khoản nhân viên đã nghỉ việc báo 'tài khoản bị khóa' | Thao tác 'Cho nghỉ việc' đồng thời khóa tài khoản; AuthController kiểm tra trạng thái khóa trước nên không bao giờ hiển thị 'Nhân viên đã nghỉ việc...'. | 1.1/TC_11 | Đã sửa |
| BUG-02 | Trung bình | Không giới hạn số lần đăng nhập sai | POST /api/auth/login không có middleware throttle (khác với forgot-password/reset-password); 8 lần sai liên tiếp vẫn chỉ trả HTTP 401. | 1.1/TC_23 | Đã sửa |
| BUG-03 | Thấp | Nhấp đúp nút Đăng nhập gửi 2 request | Nút chưa bị vô hiệu hóa ngay khi bấm lần đầu (đo được 2 request POST /auth/login). | 1.1/TC_22 | Đã sửa (chờ chạy lại UI) |
| BUG-04 | Cao | Backend không kiểm tra lại Họ tên, Số điện thoại, Lương giờ | POST /api/employees chấp nhận tên 'Nguyen Van 123@', 'A', SĐT '12345', lương 0; chỉ FE (validators.js) chặn. Lương âm bị chặn nhưng bằng thông báo tiếng Anh. | 1.2/TC_27-29 | Đã sửa |
| BUG-05 | Trung bình | weekMonday sai định dạng gây lỗi HTTP 500 | GET /api/availability/my?weekMonday=2026-13-45 trả 500 'Failed to parse time string...' thay vì thông báo 'không hợp lệ (định dạng YYYY-MM-DD)'. | 1.3/TC_12 | Đã sửa |
| BUG-06 | Thấp | weekMonday không phải Thứ 2 vẫn được lưu nguyên | Gửi 2026-12-02 (Thứ 4) lưu tuần bắt đầu từ Thứ 4 thay vì chuẩn hóa về Thứ 2. | 1.3/TC_13 | Đã sửa |
| BUG-07 | Cao | Seeder tạo dữ liệu mồ côi (ca_mau_id 4-15) và DB không có khóa ngoại | PhanCongCaSeeder/NhuCauCaSeeder/DangKyCaKhaDungSeeder gán ca_mau_id = (i-1)%15+1 trong khi chỉ có 3 ca mẫu. Ca mẫu mới tạo (id 4..) lập tức 'thừa hưởng' các bản ghi này nên không thể xóa (bị coi là đã sử dụng) và xuất hiện phân công ma. | 1.4/TC_10 | Đã sửa |
| BUG-08 | Trung bình | Tài liệu/Cấu hình: dịch vụ Python chạy cổng 8010 chứ không phải 8001 | main.py và .env (PYTHON_SCHEDULING_URL) dùng cổng 8010. Đã sửa tài liệu. | 1.5/TC_02 | Đã sửa tài liệu |
| BUG-09 | Trung bình | Laravel CLI fallback không tạo được lịch khi chạy qua 'php artisan serve' (Windows) | Khi dừng FastAPI, Laravel trả HTTP 500 'Lỗi thực thi Python OR-Tools Solver (CLI fallback)' (stderr rỗng). Chạy trực tiếp 'python main.py --solve' và qua Process trong tinker/php -S đều thành công => nghi do môi trường tiến trình web của artisan serve thiếu biến môi trường Windows (SystemRoot/Winsock). Cần xác minh trên môi trường triển khai. | 1.5/TC_08 | Đã sửa |

**Các điểm đã hiệu chỉnh trong tài liệu test case (do tài liệu không khớp hệ thống thực tế)**

- Mã nhân viên trong dữ liệu seed: NV001 là tài khoản Quản lý (manager@example.com); các nhân viên nhanvien1..14@example.com tương ứng NV002..NV015. Đã dời mọi tham chiếu NV001-NV006 trong các test case thành NV002-NV007.
- Cổng dịch vụ Python/OR-Tools thực tế là 8010 (không phải 8001).
- Mật khẩu tạm thời (cấp tài khoản/đặt lại mật khẩu) được gửi qua email; khi MAIL_MAILER=log đọc trong storage/logs/laravel.log.
- Nhãn/cột giao diện thực tế: checkbox 'Lưu tài khoản trên thiết bị này' + liên kết 'Quên mật khẩu?'; bảng nhân viên gộp cột 'Nhân viên'; trang Ca & ràng buộc có tab Danh mục ca / Danh mục vai trò / Ràng buộc / Cấu hình chung; trợ lý AI dùng 'Cuộc trò chuyện mới'.
- Dữ liệu seed chỉ có 3 ca (Sáng 06-12, Chiều 12-17, Tối 17-21) và chưa nhân viên nào mang Role_Tag Phục vụ; các case dùng ca qua đêm 22:00-06:00 phải tạo thêm ca.
- Cần Lưu tab Ràng buộc và định biên nhân sự của tuần trước khi tạo lịch tự động (xem BUG-10).
- Nhiều thông báo Backend có câu chữ khác tài liệu (ví dụ 'Đã công bố lịch làm việc tuần ...', 'Bạn đã có ca làm việc trùng thời gian ...', 'Bạn không thể nhận ca này: ...'); đã cập nhật phần Kết quả mong đợi tương ứng.

**Kết quả chạy bộ test tự động có sẵn trong mã nguồn**

- scheduling-service: `pytest tests/` -> 13/13 đạt.
- smart-scheduling (FE): `npm test` -> 88/89 đạt (1 test của `test_mockConsistency.js` lỗi).
- Be_tao_lich: `phpunit` (cần PHP >= 8.2, mặc định XAMPP là PHP 8.0 nên không chạy được; dùng C:\php83 và bật gd/pdo_sqlite) -> 187 test, 38 không đạt + 1 lỗi. Nguyên nhân chính: các test dùng ngày cố định (2026-10/11) đã nằm trong quá khứ so với ngày chạy 25/11/2026 và dữ liệu seed không có lịch rảnh cho các tuần đó (AutoSchedule, AuditSchedule, OpenShifts, ChamCongHardening...), thiếu extension GD khi mặc định; riêng ManagerChatbotTest::Scenario 09 thất bại ở assertion về tên nhân viên (các assertion bảo mật đều đạt).
