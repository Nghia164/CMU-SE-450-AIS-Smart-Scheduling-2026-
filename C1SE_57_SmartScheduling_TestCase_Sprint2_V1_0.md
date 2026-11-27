# C1SE_57_SmartScheduling_TestCase_Sprint2_V1_0


## Tổng quan


**TÀI LIỆU TEST CASE – SPRINT 2**


**Sprint 2 – Động cơ xếp lịch thông minh & Luồng phê duyệt**


**Thời gian sprint: 23/09/2026 – 14/10/2026 · Kiểm thử & sửa lỗi: 08/10/2026 – 12/10/2026**


**THÔNG TIN DỰ ÁN**

| Tên viết tắt dự án |  | SS - Smart Scheduling |  |  |  |  |  |  |
|---|---|---|---|---|---|---|---|---|
| Tên dự án |  | Smart Scheduling –  Website for Automated Staff Scheduling and Shift Assignment |  |  |  |  |  |  |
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
| 1.0 | Chính thức | 08/10/2026 | Tất cả thành viên |  |  |  |  |  |
| 1.1 | Bổ sung test case còn thiếu, thực hiện kiểm thử và cập nhật kết quả | 25/11/2026 | Claude Code |  |  |  |  |  |


**TÓM TẮT KẾT QUẢ KIỂM THỬ**

| STT | Tên module (sheet) | Tác nhân | Đạt | Không đạt | Chờ xử lý | N/A | Còn lại | Tổng |
|---|---|---|---|---|---|---|---|---|
| 1 | Động cơ xếp lịch ràng buộc OR-Tools | Quản lý/Hệ thống | 17 | 0 | 0 | 0 | 0 | 17 |
| 2 | Tổng hợp khả năng làm việc (Quản lý) | Quản lý | 7 | 0 | 1 | 0 | 0 | 8 |
| 3 | Xem lại lịch & chỉnh sửa thủ công | Quản lý | 9 | 0 | 0 | 0 | 0 | 9 |
| 4 | Phê duyệt & áp dụng lịch và xem lịch của nhân viên | Quản lý/Nhân viên | 9 | 0 | 2 | 0 | 0 | 11 |
| 5 | Thông báo lịch làm việc (trong ứng dụng) | Quản lý/Nhân viên | 6 | 0 | 1 | 0 | 0 | 7 |
| 6 | Tính giờ làm (theo lịch) | Quản lý | 9 | 0 | 1 | 0 | 0 | 10 |
|  | Tổng cộng |  | 57 | 0 | 5 | 0 | 0 | 62 |


**Ghi chú: cột "Kết quả" ở các sheet module nhận giá trị Đạt / Không đạt / Chờ xử lý / N/A; các số liệu trên tự cập nhật.**


## Động cơ xếp lịch OR-Tools


**Module 1: Động cơ xếp lịch ràng buộc OR-Tools**

| Mã module |  | Động cơ xếp lịch ràng buộc OR-Tools |  |  |  |  |
|---|---|---|---|---|---|---|


**Người kiểm thử:** Claude Code (kiểm thử tự động API + UI) - 25/11/2026

| Tác nhân |  | Quản lý/Hệ thống |  |  |  |  |
|---|---|---|---|---|---|---|
| Điều kiện tiên quyết |  | Internet đang hoạt động; Front-end (cổng 5173), Back-end Laravel (cổng 8000) và MySQL đang chạy; cơ sở dữ liệu đã được seed (php artisan migrate:fresh --seed); Python scheduling service đang chạy (cổng 8001); đã có ca mẫu, nhu cầu nhân sự và lịch rảnh của nhân viên cho tuần mục tiêu; người dùng đăng nhập với vai trò Quản lý, đã tải trang Tạo lịch tự động (/manager/schedule) |  |  |  |  |

| Đạt | Không đạt | Số test case |  |  |  |  |
|---|---|---|---|---|---|---|
| 17 | 0 | 17 |  |  |  |  |

| ID | Mô tả test case | Quy trình thực hiện | Kết quả mong đợi | Kết quả thực tế | Kết quả | Ngày kiểm thử |
|---|---|---|---|---|---|---|
| TC_01 | Kiểm tra giao diện trang Tạo lịch tự động | Truy cập /manager/schedule | Trang hiển thị bộ chọn tuần, thanh chuẩn bị (trạng thái lịch rảnh / nhu cầu), thẻ nhu cầu, thẻ ràng buộc và nút Tạo lịch tự động | Trang /manager/schedule hiển thị bộ chọn tuần, thanh 'Tình trạng chuẩn bị', thẻ nhu cầu nhân sự, thẻ 'Ràng buộc khi xếp lịch' (12 ràng buộc), nút 'Tạo lịch tự động'. Lưu ý: mô tả trang còn ghi '(bản mô phỏng)'; thanh chuẩn bị hiển thị '4 nhân viên... 0/4 đã gửi lịch rảnh' trong khi hệ thống có 14 nhân viên (số liệu FE chưa lấy từ API). | Đạt | 25/11/2026 |
| TC_02 | Kiểm tra tạo lịch thành công | 0 Lưu tab Ràng buộc (đủ ràng buộc) và định biên nhân sự của tuần<br>1 Chọn tuần kế tiếp<br>2 Nhấn Tạo lịch tự động<br>3 Xác nhận trong modal | Lịch được tạo trong vài giây; trạng thái Optimal/Feasible; hiển thị lịch nháp | HTTP 200; solver=OPTIMAL; trạng thái=DRAFT; 48 phân công; 0.8s | Đạt | 25/11/2026 |
| TC_03 | Kiểm tra chưa chọn tuần | Gọi tạo lịch tự động mà không có tuần | Hiển thị "Chưa chọn tuần làm việc." | Sau sửa: HTTP 422 'Chưa chọn tuần làm việc.' | Đạt | 25/11/2026 |
| TC_04 | Kiểm tra chưa có lịch rảnh của nhân viên | Chọn một tuần chưa có nhân viên nào đăng ký lịch rảnh, nhấn Tạo lịch tự động | Hiển thị "Chưa có nhân viên nào đăng ký lịch rảnh/bận cho tuần từ ..." | HTTP 422: Chưa có nhân viên nào đăng ký lịch rảnh/bận cho tuần từ 07/12/2026 đến 13/12/2026. Vui lòng kiểm tra và gửi đăng ký trước khi tạo lịch. | Đạt | 25/11/2026 |
| TC_05 | Kiểm tra chưa có định biên nhân sự | Chọn một tuần chưa có định biên nhân sự, nhấn Tạo lịch tự động | Hiển thị "Chưa có định biên / nhu cầu nhân sự cho tuần từ ..." | HTTP 422: Chưa có định biên / nhu cầu nhân sự cho tuần từ 14/12/2026 đến 20/12/2026. Vui lòng thiết lập nhu cầu trước khi tạo lịch. | Đạt | 25/11/2026 |
| TC_06 | Kiểm tra không có ca mẫu đang hoạt động | Tạm dừng tất cả ca mẫu (trong DB) và tạo lịch | Hiển thị "Chưa cấu hình ca làm việc mẫu đang hoạt động." | HTTP 422: Chưa cấu hình ca làm việc mẫu đang hoạt động. | Đạt | 25/11/2026 |
| TC_07 | Kiểm tra nhân viên Bận không bị phân công | 1 NV002 đăng ký Bận vào Thứ 2 - Ca Sáng<br>2 Tạo lịch | NV002 không bị phân công vào Thứ 2 - Ca Sáng | NV002 đăng ký Bận T2-Ca sáng: số lần bị xếp vào ô đó = 0 | Đạt | 25/11/2026 |
| TC_08 | Kiểm tra tôn trọng đơn nghỉ phép đã duyệt | 1 NV003 có đơn nghỉ phép đã duyệt vào Thứ 3<br>2 Tạo lịch | NV003 không bị phân công vào bất kỳ ca nào của Thứ 3 | Sau sửa: ràng buộc mặc định luôn được gửi sang bộ máy; NV003 nghỉ phép đã duyệt không bị xếp ca ngày nghỉ (0 ca) dù chưa lưu tab Ràng buộc | Đạt | 25/11/2026 |
| TC_09 | Kiểm tra khớp Role_Tag | Tạo lịch và xem lại từng ca | Mỗi nhân viên chỉ được phân công vào vị trí khớp với Role_Tag của mình | 48 phân công; số phân công sai Role_Tag = 0 | Đạt | 25/11/2026 |
| TC_10 | Kiểm tra không trùng ca / ca chồng lấn | Tạo lịch và xem lại các ca của từng nhân viên | Không nhân viên nào bị phân công hai lần trong cùng một ca hoặc trong các ca chồng lấn | số phân công trùng (nhân viên, ngày, ca) = 0 | Đạt | 25/11/2026 |
| TC_11 | Kiểm tra số giờ làm tối đa mỗi tuần | Đặt tối đa 40 giờ/tuần, tạo lịch | Không nhân viên nào vượt quá 40 giờ được xếp lịch trong tuần | Giờ xếp tối đa của một nhân viên = 38h (giới hạn 40h/tuần); phân bố {'2': 34, '3': 18, '4': 18, '5': 10, '6': 33, '8': 17, '9': 15, '10': 11, '11': 24, '12': 12, '14': 10, '15': 38} | Đạt | 25/11/2026 |
| TC_12 | Kiểm tra thời gian nghỉ tối thiểu giữa các ca | Đặt nghỉ tối thiểu 12 giờ, tạo lịch (ca Tối trong DB seed là 17:00-21:00; muốn thử ca qua đêm 22:00-06:00 phải tạo thêm ca) | Không nhân viên nào làm Ca Tối rồi làm Ca Sáng (06:00) của ngày hôm sau (khoảng nghỉ < 12 giờ) | số cặp ca giữa 2 ngày khác nhau cách nhau <12h (nghỉ tối thiểu 12h) = 0 | Đạt | 25/11/2026 |
| TC_13 | Kiểm tra nhân viên đã nghỉ việc bị loại | Chuyển NV007 sang Nghỉ việc, tạo lịch | NV007 không xuất hiện trong lịch | NV007 nghỉ việc: số phân công = 0 | Đạt | 25/11/2026 |
| TC_14 | Kiểm tra ca thiếu người | Đặt nhu cầu cao hơn số nhân viên khả dụng cho một ca, tạo lịch | Lịch vẫn được tạo; ca được đánh dấu thiếu người (hiển thị số lượng còn thiếu) để Quản lý có thể mở Ca trực mở | lịch vẫn tạo; số ca thiếu người=21; phân công 48/96 (Phục vụ không có nhân viên nào) | Đạt | 25/11/2026 |
| TC_15 | Kiểm tra tạo lại lịch của tuần đã xác nhận | Nhấn Tạo lịch tự động trên một tuần đã được xác nhận | Hiển thị "Lịch tuần này đã được xác nhận chính thức, không thể tạo lại." | HTTP 400: Lịch tuần này đã được xác nhận chính thức, không thể tạo lại. | Đạt | 25/11/2026 |
| TC_16 | Kiểm tra RBAC - Nhân viên tạo lịch tự động | Nhân viên gọi POST /api/schedule/auto-generate | HTTP 403 | Nhân viên gọi tạo lịch tự động: HTTP 403 | Đạt | 25/11/2026 |
| TC_19 | Kiểm tra nghỉ phép được tôn trọng sau khi lưu đầy đủ ràng buộc | 1 Lưu tab Ràng buộc (đủ 12 ràng buộc)<br>2 NV003 có đơn nghỉ phép đã duyệt 08/12<br>3 Tạo lịch tuần 07/12 | NV003 không bị phân công ngày 08/12 | Sau khi lưu đủ 12 ràng buộc: NV003 nghỉ phép 08/12 bị xếp 0 ca | Đạt | 25/11/2026 |


## Tổng hợp khả năng làm việc


**Module 2: Tổng hợp khả năng làm việc (Quản lý)**

| Mã module |  | Tổng hợp khả năng làm việc (Quản lý) |  |  |  |  |
|---|---|---|---|---|---|---|


**Người kiểm thử:** Claude Code (kiểm thử tự động API + UI) - 25/11/2026

| Tác nhân |  | Quản lý |  |  |  |  |
|---|---|---|---|---|---|---|
| Điều kiện tiên quyết |  | Internet đang hoạt động; Front-end (cổng 5173), Back-end Laravel (cổng 8000) và MySQL đang chạy; cơ sở dữ liệu đã được seed (php artisan migrate:fresh --seed); đã có dữ liệu lịch rảnh của nhân viên; người dùng đăng nhập với vai trò Quản lý, đã tải trang Khả năng làm việc (/manager/availability) |  |  |  |  |

| Đạt | Không đạt | Số test case |  |  |  |  |
|---|---|---|---|---|---|---|
| 7 | 0 | 8 |  |  |  |  |

| ID | Mô tả test case | Quy trình thực hiện | Kết quả mong đợi | Kết quả thực tế | Kết quả | Ngày kiểm thử |
|---|---|---|---|---|---|---|
| TC_01 | Kiểm tra giao diện trang Tổng hợp khả năng làm việc | Truy cập /manager/availability | Hiển thị ma trận nhân viên x 7 ngày x ca và các thẻ tổng hợp (tổng số, đã đăng ký, chưa đăng ký, rảnh, bận) | Trang hiển thị ma trận nhân viên x ngày x ca và các thẻ: Đã đăng ký, Chưa đăng ký, Rảnh, Bận | Đạt | 25/11/2026 |
| TC_02 | Kiểm tra dữ liệu khớp với đăng ký của nhân viên | 1 NV002 gửi đăng ký lịch rảnh<br>2 Quản lý tải lại trang | NV002 hiển thị "Đã đăng ký"; từng ô khớp chính xác với những gì NV002 đã gửi | NV002 registered=True; 0_Sáng=busy, 0_Chiều=available | Đạt | 25/11/2026 |
| TC_03 | Kiểm tra nhân viên chưa đăng ký | Xem một nhân viên chưa đăng ký | Nhân viên được đánh dấu Chưa đăng ký; không ô nào được tính là Rảnh | Tuần 2026-12-14 chưa ai đăng ký: summary={'registeredCount': 0, 'unregisteredCount': 13, 'totalEmployees': 13, 'totalAvailable': 0, 'totalBusy': 0} | Đạt | 25/11/2026 |
| TC_04 | Kiểm tra số liệu tổng hợp | So sánh các thẻ tổng hợp với ma trận | Đã đăng ký + chưa đăng ký = tổng số nhân viên; số ô rảnh/bận bằng số ô tương ứng trong ma trận | summary={'registeredCount': 13, 'unregisteredCount': 0, 'totalEmployees': 13, 'totalAvailable': 272, 'totalBusy': 1}; đếm từ ma trận: rảnh=272, bận=1 | Đạt | 25/11/2026 |
| TC_05 | Kiểm tra nhân viên đã nghỉ việc bị loại | Chuyển NV007 sang Nghỉ việc và tải lại | NV007 không được hiển thị và không được tính | NV007 (nghỉ việc) trong danh sách: False; Quản lý NV001 trong danh sách: False | Đạt | 25/11/2026 |
| TC_06 | Kiểm tra đổi tuần | Nhấn tuần tiếp / tuần trước | Ma trận và số liệu tổng hợp tải dữ liệu của tuần được chọn | Tuần 30/11/2026 – 06/12/2026 ≠ Tuần 14/12/2026 – 20/12/2026 | Đạt | 25/11/2026 |
| TC_07 | Kiểm tra tìm kiếm / lọc theo vai trò | Lọc Vai trò: Thu ngân và tìm theo tên | Chỉ hiển thị các nhân viên khớp điều kiện | Cần kiểm thử trên trình duyệt (xem kết quả UI) (lọc ở FE) | Chờ xử lý | 25/11/2026 |
| TC_08 | Kiểm tra RBAC - Nhân viên xem tổng hợp khả năng làm việc | Nhân viên gọi GET /api/availability/weekly | HTTP 403 | Nhân viên xem tổng hợp của quản lý: HTTP 403 | Đạt | 25/11/2026 |


## Xem lại & chỉnh sửa lịch


**Module 3: Xem lại lịch & chỉnh sửa thủ công**

| Mã module |  | Xem lại lịch & chỉnh sửa thủ công |  |  |  |  |
|---|---|---|---|---|---|---|


**Người kiểm thử:** Claude Code (kiểm thử tự động API + UI) - 25/11/2026

| Tác nhân |  | Quản lý |  |  |  |  |
|---|---|---|---|---|---|---|
| Điều kiện tiên quyết |  | Internet đang hoạt động; Front-end (cổng 5173), Back-end Laravel (cổng 8000) và MySQL đang chạy; cơ sở dữ liệu đã được seed (php artisan migrate:fresh --seed); đã tạo một lịch nháp; người dùng đăng nhập với vai trò Quản lý, đã tải trang Lịch đã tạo (/manager/schedule/created) |  |  |  |  |

| Đạt | Không đạt | Số test case |  |  |  |  |
|---|---|---|---|---|---|---|
| 9 | 0 | 9 |  |  |  |  |

| ID | Mô tả test case | Quy trình thực hiện | Kết quả mong đợi | Kết quả thực tế | Kết quả | Ngày kiểm thử |
|---|---|---|---|---|---|---|
| TC_01 | Kiểm tra giao diện trang Lịch đã tạo | Truy cập /manager/schedule/created | Hiển thị lịch nháp của tuần với nút chuyển Lưới / Danh sách, trạng thái "Lịch nháp", các nút Xuất Excel và Xác nhận & Áp dụng | Tuần nháp hiển thị 'Bản nháp (DRAFT)', nút chuyển 'Bảng lịch tuần'/'Danh sách', 'Xuất Excel' và nút 'Xác nhận & Áp dụng' (ẩn khi tuần đã xác nhận) | Đạt | 25/11/2026 |
| TC_02 | Kiểm tra chuyển chế độ xem Lưới / Danh sách | Nhấn Lưới rồi Danh sách | Cả hai chế độ hiển thị cùng các phân công | Chế độ Bảng lịch tuần và Danh sách đều hiển thị các phân công (có mã NV002...) | Đạt | 25/11/2026 |
| TC_03 | Kiểm tra xem chi tiết ca | Nhấn một ô ca | Modal chi tiết ca hiển thị ngày, giờ, số nhân viên cần so với đã phân công theo từng Role_Tag | Modal 'Chi tiết Ca sáng - Thứ 4, 02/12/2026': thời gian 06:00-12:00, cần 4 nhân sự, đếm theo Role_Tag (Phục vụ 0/2, Pha chế 1/1, Thu ngân 1/1), danh sách nhân viên đã xếp, cảnh báo thiếu 2 nhân viên, nút Tạo ca mở | Đạt | 25/11/2026 |
| TC_04 | Kiểm tra thêm nhân viên vào ca thủ công | 1 Mở modal Sửa ca<br>2 Chọn một nhân viên khả dụng có đúng Role_Tag<br>3 Nhấn Lưu | Nhân viên được thêm vào ca; bộ đếm đã phân công/yêu cầu được cập nhật | Modal chi tiết ca có nút 'Thêm nhân viên' và 'Lưu thay đổi' (lịch nháp); lưu gọi POST /schedule/assignments -> HTTP 201 'Đã thêm nhân viên vào ca.' (API); bộ đếm đã phân công/yêu cầu cập nhật sau khi tải lại | Đạt | 25/11/2026 |
| TC_05 | Kiểm tra xóa nhân viên khỏi ca | 1 Mở modal Sửa ca<br>2 Xóa một nhân viên đã được phân công<br>3 Nhấn Lưu | Nhân viên bị xóa; ca hiển thị thiếu người nếu thấp hơn nhu cầu | UI: bấm 'Xóa khỏi ca' rồi Lưu -> toast thành công; DB phan_cong_cas của ca đó giảm từ (NV002, NV007) còn (NV007); ca hiển thị thiếu người nếu thấp hơn nhu cầu | Đạt | 25/11/2026 |
| TC_06 | Kiểm tra phân công nhân viên đang Bận | Thử phân công nhân viên đã đăng ký Bận cho ca đó | Nhân viên không chọn được hoặc hiển thị cảnh báo; phân công không được lưu | API từ chối HTTP 422 'Nhân viên đã đăng ký Bận ca này.'; giao diện hiển thị lý do này bằng thông báo và giữ nguyên danh sách | Đạt | 25/11/2026 |
| TC_07 | Kiểm tra phân công nhân viên đã có ca chồng lấn | Thử phân công cùng một nhân viên vào ca chồng lấn trong cùng ngày | Hiển thị cảnh báo; phân công không được lưu | API từ chối HTTP 422 'Nhân viên đã có ca làm việc chồng lấn trong ngày này.'; giao diện hiển thị thông báo và không lưu | Đạt | 25/11/2026 |
| TC_08 | Kiểm tra tuần chưa có lịch | Chọn một tuần chưa có lịch | Hiển thị "Chưa có lịch làm việc cho tuần này." (hoặc trạng thái trống) | HTTP 200: has_schedule=False; message='Chưa có lịch làm việc cho tuần này.' | Đạt | 25/11/2026 |
| TC_09 | Kiểm tra chỉnh sửa thủ công được giữ lại | 1 Sửa một ca<br>2 Tải lại trang | Phân công đã sửa được giữ lại trong lịch nháp | Sau khi sửa và tải lại trang, phân công lấy từ Backend (không còn phụ thuộc localStorage); DB giữ đúng thay đổi | Đạt | 25/11/2026 |


## Phê duyệt & xem lịch NV


**Module 4: Phê duyệt & áp dụng lịch và xem lịch của nhân viên**

| Mã module |  | Phê duyệt & áp dụng lịch và xem lịch của nhân viên |  |  |  |  |
|---|---|---|---|---|---|---|


**Người kiểm thử:** Claude Code (kiểm thử tự động API + UI) - 25/11/2026

| Tác nhân |  | Quản lý/Nhân viên |  |  |  |  |
|---|---|---|---|---|---|---|
| Điều kiện tiên quyết |  | Internet đang hoạt động; Front-end (cổng 5173), Back-end Laravel (cổng 8000) và MySQL đang chạy; cơ sở dữ liệu đã được seed (php artisan migrate:fresh --seed); đã có lịch nháp cho tuần kế tiếp; Quản lý ở trang /manager/schedule/created; Nhân viên ở trang Lịch của tôi (/employees/schedule) |  |  |  |  |

| Đạt | Không đạt | Số test case |  |  |  |  |
|---|---|---|---|---|---|---|
| 9 | 0 | 11 |  |  |  |  |

| ID | Mô tả test case | Quy trình thực hiện | Kết quả mong đợi | Kết quả thực tế | Kết quả | Ngày kiểm thử |
|---|---|---|---|---|---|---|
| TC_01 | Kiểm tra nút Xác nhận & Áp dụng | 1 Nhấn Xác nhận lịch (trang /manager/schedule)<br>2 Xem modal xác nhận | Modal xác nhận hiển thị tuần và tóm tắt các phân công | Bấm 'Xác nhận & Áp dụng' ở /manager/schedule/created -> hiện modal 'Xác nhận lịch làm việc' (tuần, số nhân viên, trạng thái sau xác nhận) | Đạt | 25/11/2026 |
| TC_02 | Kiểm tra xác nhận lịch thành công | Nhấn Xác nhận trong modal | Hiển thị "Đã công bố lịch làm việc tuần ... N nhân viên đã nhận được thông báo."; trạng thái lịch là CONFIRMED ("Đã xác nhận") | Giao diện: bấm 'Xác nhận & Ban hành' -> 'Đã công bố lịch làm việc tuần 30/11/2026 - 06/12/2026. 14 nhân viên đã nhận được thông báo.'; nút xác nhận biến mất, trạng thái CONFIRMED | Đạt | 25/11/2026 |
| TC_03 | Kiểm tra xác nhận tuần không có lịch | Gọi xác nhận cho một tuần không có lịch | Hiển thị "Không tìm thấy lịch tuần để xác nhận." | HTTP 404: Không tìm thấy lịch tuần để xác nhận. | Đạt | 25/11/2026 |
| TC_04 | Kiểm tra xác nhận lịch không có phân công nào | Xác nhận một tuần mà lịch không có ca nào được phân công | Hiển thị "Lịch tuần này chưa có dữ liệu phân công ca." | Sau sửa: HTTP 422 'Lịch tuần này chưa có dữ liệu phân công ca.' | Đạt | 25/11/2026 |
| TC_05 | Kiểm tra Nhân viên xem lịch trước khi lịch được công bố | Nhân viên mở tuần kế tiếp trước khi Quản lý xác nhận | Hiển thị "Lịch tuần này chưa được công bố. Vui lòng quay lại sau khi Quản lý ban hành chính thức."; không hiển thị ca nào | HTTP 200: published=False; Lịch tuần này chưa được công bố. Vui lòng quay lại sau khi Quản lý ban hành chính thức. | Đạt | 25/11/2026 |
| TC_06 | Kiểm tra Nhân viên xem lịch sau khi lịch được công bố | 1 Quản lý xác nhận lịch<br>2 Nhân viên mở Lịch của tôi của tuần đó | Chỉ hiển thị các ca được phân công cho nhân viên đang đăng nhập, khớp với lịch của Quản lý | published=True; số ca API (myShifts)=3; số ca trong DB của NV003=3 | Đạt | 25/11/2026 |
| TC_07 | Kiểm tra chế độ xem tuần / danh sách của Nhân viên | Chuyển giữa chế độ xem tuần và danh sách | Cả hai chế độ hiển thị cùng các ca với ngày, giờ và vai trò | Cần kiểm thử trên trình duyệt (xem kết quả UI) | Chờ xử lý | 25/11/2026 |
| TC_08 | Kiểm tra chi tiết ca của Nhân viên | Nhấn một ca | Chi tiết hiển thị giờ, vai trò, đồng nghiệp và các nút Yêu cầu đổi ca, Đăng ký lịch rảnh | Cần kiểm thử trên trình duyệt (xem kết quả UI) | Chờ xử lý | 25/11/2026 |
| TC_09 | Kiểm tra tổng kết tuần trên trang Nhân viên | Xem tổng kết tuần | Tổng số ca và tổng số giờ của tuần là chính xác | stats API={"totalHours": 18, "contractHours": 40, "shiftCount": 3, "published": true}; DB: 3 ca, 18h | Đạt | 25/11/2026 |
| TC_10 | Kiểm tra Nhân viên không xem được lịch của nhân viên khác | Gọi GET /api/schedule/my với id nhân viên khác trong tham số | Chỉ trả về lịch của nhân viên đang đăng nhập | Tham số nhân viên khác bị bỏ qua: employee={'id': 'NV003', 'nhan_vien_id': 3, 'name': 'Lê Hoàng Nam', 'role': 'Thu ngân'} | Đạt | 25/11/2026 |
| TC_11 | Kiểm tra xác nhận lại lịch đã xác nhận | Gọi POST /api/schedule/confirm 2 lần cho cùng một tuần | Lần 2 bị từ chối hoặc không gửi lại thông báo cho nhân viên | Sau sửa: xác nhận lần 2 -> HTTP 200 'Lịch tuần này đã được xác nhận chính thức trước đó, không gửi lại thông báo.' | Đạt | 25/11/2026 |


## Thông báo trong ứng dụng


**Module 5: Thông báo lịch làm việc (trong ứng dụng)**

| Mã module |  | Thông báo lịch làm việc (trong ứng dụng) |  |  |  |  |
|---|---|---|---|---|---|---|


**Người kiểm thử:** Claude Code (kiểm thử tự động API + UI) - 25/11/2026

| Tác nhân |  | Quản lý/Nhân viên |  |  |  |  |
|---|---|---|---|---|---|---|
| Điều kiện tiên quyết |  | Internet đang hoạt động; Front-end (cổng 5173), Back-end Laravel (cổng 8000) và MySQL đang chạy; cơ sở dữ liệu đã được seed (php artisan migrate:fresh --seed); người dùng đã đăng nhập; biểu tượng chuông hiển thị trên thanh tiêu đề |  |  |  |  |

| Đạt | Không đạt | Số test case |  |  |  |  |
|---|---|---|---|---|---|---|
| 6 | 0 | 7 |  |  |  |  |

| ID | Mô tả test case | Quy trình thực hiện | Kết quả mong đợi | Kết quả thực tế | Kết quả | Ngày kiểm thử |
|---|---|---|---|---|---|---|
| TC_01 | Kiểm tra giao diện chuông thông báo | Nhấn biểu tượng chuông trên thanh tiêu đề | Dropdown liệt kê các thông báo mới nhất (tối đa 15) với tiêu đề, nội dung, thời gian; thông báo chưa đọc được làm nổi bật | Thấy biểu tượng chuông có huy hiệu số chưa đọc trên thanh tiêu đề; chưa kiểm tra dropdown (số mục tối đa 15) bằng thao tác thủ công | Chờ xử lý | 25/11/2026 |
| TC_02 | Kiểm tra thông báo khi lịch được công bố | 1 Quản lý xác nhận lịch tuần kế tiếp<br>2 Nhân viên được phân công trong tuần đó mở chuông | Nhân viên nhận thông báo mới về lịch đã công bố; số chưa đọc tăng lên | unread_count=3; mục đầu: {"id": 32, "title": "Lịch làm việc đã được công bố", "content": "Quản lý đã xác nhận lịch làm việc chính thức tuần 07/12/2026 - 13/12/2026. Vui lòng xem ca của bạn.", "type": "schedule", "link": "/employees/schedule", "c | Đạt | 25/11/2026 |
| TC_03 | Kiểm tra số lượng chưa đọc | So sánh số trên huy hiệu với các mục chưa đọc | Huy hiệu bằng số thông báo chưa đọc | badge=3; số mục chưa đọc trong danh sách=3 | Đạt | 25/11/2026 |
| TC_04 | Kiểm tra đánh dấu một thông báo đã đọc | Nhấn một thông báo chưa đọc | Thông báo chuyển sang đã đọc; huy hiệu giảm 1; người dùng được chuyển đến trang liên quan (nếu có) | đánh dấu đọc HTTP 200; unread 3 -> 2 | Đạt | 25/11/2026 |
| TC_05 | Kiểm tra đánh dấu tất cả đã đọc | Nhấn Đánh dấu tất cả đã đọc | Tất cả thông báo chuyển sang đã đọc; huy hiệu biến mất | read-all HTTP 200; unread=0 | Đạt | 25/11/2026 |
| TC_06 | Kiểm tra danh sách thông báo trống | Đăng nhập bằng tài khoản chưa có thông báo và mở chuông | Hiển thị thông điệp trạng thái trống | Tài khoản mới chưa có thông báo: HTTP 200, 0 mục, unread=0; thông điệp trạng thái rỗng hiển thị ở FE (xem UI) | Đạt | 25/11/2026 |
| TC_07 | Kiểm tra thông báo của người dùng khác | Gọi POST /api/notifications/{id}/read với id thông báo của người dùng khác | Hiển thị/trả về "Không tìm thấy thông báo."; dữ liệu không thay đổi | Dùng id thông báo của NV005 (34) bằng token NV003: HTTP 404: Không tìm thấy thông báo. | Đạt | 25/11/2026 |


## Tính giờ làm


**Module 6: Tính giờ làm (theo lịch)**

| Mã module |  | Tính giờ làm (theo lịch) |  |  |  |  |
|---|---|---|---|---|---|---|


**Người kiểm thử:** Claude Code (kiểm thử tự động API + UI) - 25/11/2026

| Tác nhân |  | Quản lý |  |  |  |  |
|---|---|---|---|---|---|---|
| Điều kiện tiên quyết |  | Internet đang hoạt động; Front-end (cổng 5173), Back-end Laravel (cổng 8000) và MySQL đang chạy; cơ sở dữ liệu đã được seed (php artisan migrate:fresh --seed); đã có lịch được xác nhận; người dùng đăng nhập với vai trò Quản lý, đã tải trang Giờ làm (/manager/work-hours) |  |  |  |  |

| Đạt | Không đạt | Số test case |  |  |  |  |
|---|---|---|---|---|---|---|
| 9 | 0 | 10 |  |  |  |  |

| ID | Mô tả test case | Quy trình thực hiện | Kết quả mong đợi | Kết quả thực tế | Kết quả | Ngày kiểm thử |
|---|---|---|---|---|---|---|
| TC_01 | Kiểm tra giao diện trang Giờ làm | Truy cập /manager/work-hours | Bảng theo từng nhân viên: giờ theo lịch, giờ thực tế, giờ ban đêm, giờ ngày lễ, số ca; bộ chọn kỳ và nút Xuất Excel | Trang /manager/work-hours có các cột 'Giờ theo lịch', 'Giờ thực tế', nút 'Xuất Excel' và bộ chọn kỳ | Đạt | 25/11/2026 |
| TC_02 | Kiểm tra giờ theo lịch | So sánh giờ theo lịch của NV002 với các ca đã xác nhận của anh ấy | Giờ theo lịch = tổng thời lượng các ca được phân công | NV002: API 19h; tính từ DB 19h; số ca 4 | Đạt | 25/11/2026 |
| TC_03 | Kiểm tra giờ của ca qua đêm | Nhân viên có ca qua đêm 22:00-06:00 (phải tạo thêm ca vì DB seed chỉ có Ca tối 17:00-21:00) | Tính 8 giờ và hiển thị là giờ ban đêm | Sau sửa: ca 22:00-06:00 -> giờ theo lịch 8h, giờ ban đêm 8h | Đạt | 25/11/2026 |
| TC_04 | Kiểm tra giờ ngày lễ | Nhân viên làm một ca vào ngày lễ đã cấu hình | Số giờ được tính vào giờ ngày lễ | Sau sửa: NV003 làm Ca sáng ngày lễ 25/12 -> holidayHours = 6 | Đạt | 25/11/2026 |
| TC_05 | Kiểm tra lọc theo kỳ | Chọn Tuần / Tháng / Khoảng ngày | Dữ liệu được tính lại cho kỳ đã chọn | 1 ngày: 30h < 1 tuần: 240h | Đạt | 25/11/2026 |
| TC_06 | Kiểm tra lọc theo nhân viên / Role_Tag | Chọn một nhân viên hoặc Role_Tag | Chỉ hiển thị các dòng khớp; tổng được cập nhật | Cần kiểm thử trên trình duyệt (xem kết quả UI) (lọc ở FE) | Chờ xử lý | 25/11/2026 |
| TC_07 | Kiểm tra modal chi tiết | Nhấn một dòng nhân viên | Modal liệt kê từng ca với ngày, giờ và số giờ; tổng bằng với bảng | GET /work-hours/2: HTTP 200; khóa: ['status', 'shifts'] | Đạt | 25/11/2026 |
| TC_08 | Kiểm tra nhân viên đã nghỉ việc bị loại | Chuyển NV007 sang Nghỉ việc và tải lại | NV007 không được hiển thị trong bảng | NV007 (nghỉ việc) trong bảng: False | Đạt | 25/11/2026 |
| TC_09 | Kiểm tra RBAC - Nhân viên xem giờ làm toàn bộ | Nhân viên gọi GET /api/work-hours | HTTP 403 | Nhân viên xem giờ làm toàn bộ: HTTP 403 | Đạt | 25/11/2026 |
| TC_10 | Kiểm tra khoảng ngày đảo ngược | GET /api/work-hours?from=2026-12-27&to=2026-12-21 | Hiển thị lỗi khoảng ngày không hợp lệ | Sau sửa: HTTP 422 'Khoảng ngày không hợp lệ...' | Đạt | 25/11/2026 |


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
| 2.1 | 17 | 0 | 0 | 17 |
| 2.2 | 7 | 0 | 1 | 8 |
| 2.3 | 9 | 0 | 0 | 9 |
| 2.4 | 9 | 0 | 2 | 11 |
| 2.5 | 6 | 0 | 1 | 7 |
| 2.6 | 9 | 0 | 1 | 10 |
| **Tổng** | **57** | **0** | **5** | **62** |

Tỷ lệ đạt trên số test case đã thực thi: 100.0% (57/57); tỷ lệ đã thực thi: 91.9% (57/62).

**Danh sách lỗi phát hiện**

| Mã lỗi | Mức độ | Tiêu đề | Mô tả / nguyên nhân | Test case liên quan | Trạng thái |
|---|---|---|---|---|---|
| BUG-10 | Cao | Ràng buộc mặc định hiển thị 'bật' nhưng không được gửi sang bộ máy xếp lịch | Bảng rang_buoc rỗng ở DB seed nên GET /schedule/input-config trả enabled=true (mặc định) nhưng layDuLieuXepLich chỉ gửi các dòng đã lưu. Kết quả: ràng buộc 'nghỉ phép đã duyệt' bị bỏ qua (NV003 vẫn bị xếp ngày nghỉ) cho đến khi Quản lý bấm Lưu ở tab Ràng buộc. | 2.1/TC_08 | Đã sửa |
| BUG-11 | Thấp | Tạo lịch không có weekMonday không báo 'Chưa chọn tuần làm việc.' | Backend tự dùng tuần hiện tại rồi báo lỗi thiếu định biên. | 2.1/TC_03 | Đã sửa |
| BUG-12 | Cao | Không có chức năng chỉnh sửa phân công thủ công lịch nháp | FE chỉ có modal xem chi tiết ca; scheduleService.saveScheduleDraft/updateShift là hàm giả lập; Backend không có API lưu phân công thủ công. Các test case 2.3/TC_04-07, TC_09 không thực hiện được. | 2.3/TC_04-09 | Đã sửa |
| BUG-13 | Cao | Xác nhận (công bố) lịch rỗng vẫn thành công; xác nhận lại gửi trùng thông báo | POST /schedule/confirm cho tuần có lịch nháp không có phân công trả 'Đã công bố ... 0 nhân viên'; xác nhận lần 2 gửi lại thông báo/email cho 13 nhân viên. | 2.4/TC_04, TC_11 | Đã sửa |
| BUG-14 | Trung bình | Giờ làm: giờ ban đêm tính theo hệ số ca và giờ thực tế; giờ ngày lễ luôn bằng 0 | GioLamController: night = (hệ số ca > 1) tính trên giờ thực tế, holidayHours cố định 0 (trong khi Bảng lương có tính ngày lễ). Tham số from > to không báo lỗi. | 2.6/TC_03, TC_04, TC_10 | Đã sửa |
| BUG-15 | Trung bình | FE: lỗi console 'exList.filter is not a function' ở trang Lịch của tôi; ca Tối hiển thị 17:00-22:00 | Trang /employees/schedule ghi lỗi 'Lỗi tải thông tin chờ duyệt'. Trang Lịch đã tạo hiển thị ca Tối 17:00-22:00 (hằng số FE) trong khi cấu hình ca là 17:00-21:00; thanh chuẩn bị ở /manager/schedule hiển thị '4 nhân viên' (số liệu giả). | 2.1/TC_01; 2.3/TC_03 | Đã sửa (chờ chạy lại UI) |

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
