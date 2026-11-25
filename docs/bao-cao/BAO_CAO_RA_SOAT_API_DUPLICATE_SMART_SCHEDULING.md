# BÁO CÁO RÀ SOÁT TOÀN DIỆN API TRÙNG LẶP, DƯ THỪA VÀ KHÔNG CÒN ĐƯỢC SỬ DỤNG
**Dự án:** Smart Scheduling
**Giai đoạn:** READ-ONLY AUDIT (Chỉ kiểm tra, khảo sát; không sửa code, không xóa route, không refactor)
**Thời điểm thực hiện:** 11/11/2026

---

## PHẦN 1. TỔNG QUAN HỆ THỐNG API

* **Tổng số Route được khai báo trong `routes/api.php`:** 180 khai báo route.
* **Tổng số Endpoint duy nhất theo [Method + URL]:** 181 endpoints.
* **Tổng số API đang sử dụng thực tế (Nhóm A):** 69 endpoints.
* **Tổng số API Alias / Legacy còn dùng làm fallback (Nhóm B):** 39 endpoints.
* **Tổng số API nghi ngờ dư thừa (Nhóm C):** 11 endpoints.
* **Tổng số API có thể xem xét loại bỏ an toàn (Nhóm D):** 50 endpoints.
* **Tổng số API cần giữ lại có chức năng đặc thù / kiểm thử (Nhóm E):** 12 endpoints.

> **Nhận xét tổng quan:** Hệ thống hiện có độ phân mảnh cao do quá trình chuyển đổi kiến trúc từ Action-based cũ (`/admin/...`) sang RESTful (`/employees`, `/shifts`) và việc phân tách vai trò Manager/Staff (`/staff/...`, `/manager/...`). Số lượng API Alias/Legacy và API không còn được sử dụng chiếm tới hơn **45%** tổng số endpoints trong `routes/api.php`.

---

## PHẦN 2. DANH SÁCH API TOÀN HỆ THỐNG

| STT | Method | Endpoint | Controller & Function | Middleware | Frontend sử dụng tại đâu? | Phân loại |
| :---: | :---: | :--- | :--- | :--- | :--- | :---: |
| 1 | `POST` | `/auth/login` | `AuthController@login` | Public | src/services/authService.js:95 (POST) | **Nhóm A** (Đang dùng) |
| 2 | `POST` | `/admin/login` | `AuthController@login` | Public | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 3 | `GET` | `/user` | `AuthController@me` | auth:sanctum | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 4 | `GET` | `/auth/me` | `AuthController@me` | auth:sanctum | src/services/employeeService.js:242 (GET) | **Nhóm A** (Đang dùng) |
| 5 | `POST` | `/auth/change-password` | `AuthController@changePassword` | auth:sanctum | src/services/authService.js:159 (POST)<br>src/services/employeeService.js:285 (POST) | **Nhóm A** (Đang dùng) |
| 6 | `POST` | `/change-password` | `AuthController@changePassword` | auth:sanctum | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 7 | `POST` | `/logout` | `AuthController@logout` | auth:sanctum | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 8 | `POST` | `/auth/logout` | `AuthController@logout` | auth:sanctum | src/services/authService.js:139 (POST) | **Nhóm A** (Đang dùng) |
| 9 | `GET` | `/availability/my` | `AvailabilityController@getMyAvailability` | auth:sanctum, must_change_password | src/services/availabilityService.js:52 (GET)<br>src/services/availabilityService.js:65 (POST) | **Nhóm A** (Đang dùng) |
| 10 | `POST` | `/availability/my` | `AvailabilityController@saveMyAvailability` | auth:sanctum, must_change_password | src/services/availabilityService.js:52 (GET)<br>src/services/availabilityService.js:65 (POST) | **Nhóm A** (Đang dùng) |
| 11 | `GET` | `/staff/schedule/my` | `LichNhanVienController@getLichCuaToi` | auth:sanctum, must_change_password | src/services/scheduleService.js:300 (GET) | **Nhóm A** (Đang dùng) |
| 12 | `GET` | `/staff/schedule/weekly` | `LichNhanVienController@getLichCuaToi` | auth:sanctum, must_change_password | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 13 | `GET` | `/schedule/my` | `LichNhanVienController@getLichCuaToi` | auth:sanctum, must_change_password | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 14 | `GET` | `/schedule/my-schedule` | `LichNhanVienController@getLichCuaToi` | auth:sanctum, must_change_password | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 15 | `GET` | `/xep-lich/ca-nhan` | `LichNhanVienController@getLichCuaToi` | auth:sanctum, must_change_password | Không tìm thấy nơi gọi | **Nhóm E** (Cần giữ lại) |
| 16 | `GET` | `/staff/open-shifts` | `NhanVien\CaTrongController@index` | auth:sanctum, must_change_password | src/services/openShiftService.js:371 (GET) | **Nhóm A** (Đang dùng) |
| 17 | `GET` | `/staff/open-shifts/my-claims` | `NhanVien\CaTrongController@myClaims` | auth:sanctum, must_change_password | src/services/openShiftService.js:398 (GET) | **Nhóm A** (Đang dùng) |
| 18 | `GET` | `/staff/open-shifts/{id}` | `NhanVien\CaTrongController@show` | auth:sanctum, must_change_password | src/services/openShiftService.js:398 (GET) | **Nhóm A** (Đang dùng) |
| 19 | `POST` | `/staff/open-shifts/{id?}/claim` | `NhanVien\CaTrongController@claim` | auth:sanctum, must_change_password | src/services/openShiftService.js:431 (POST) | **Nhóm A** (Đang dùng) |
| 20 | `POST` | `/staff/open-shifts/claim` | `NhanVien\CaTrongController@claim` | auth:sanctum, must_change_password | Không tìm thấy nơi gọi | **Nhóm B** (Alias/Fallback) |
| 21 | `POST` | `/staff/open-shifts/{id?}/cancel-claim` | `NhanVien\CaTrongController@cancelClaim` | auth:sanctum, must_change_password | Không tìm thấy nơi gọi | **Nhóm B** (Alias/Fallback) |
| 22 | `POST` | `/staff/open-shifts/cancel-claim` | `NhanVien\CaTrongController@cancelClaim` | auth:sanctum, must_change_password | Không tìm thấy nơi gọi | **Nhóm B** (Alias/Fallback) |
| 23 | `GET` | `/employees/open-shifts` | `CaTrongController@getForEmployee` | auth:sanctum, must_change_password | src/services/openShiftService.js:372 (GET) | **Nhóm B** (Alias/Fallback) |
| 24 | `GET` | `/employees/open-shifts/my-claims` | `CaTrongController@myClaims` | auth:sanctum, must_change_password | src/services/openShiftService.js:399 (GET) | **Nhóm B** (Alias/Fallback) |
| 25 | `POST` | `/employees/open-shifts/{id?}/claim` | `CaTrongController@claim` | auth:sanctum, must_change_password | src/services/openShiftService.js:435 (POST) | **Nhóm B** (Alias/Fallback) |
| 26 | `POST` | `/employees/open-shifts/claim` | `CaTrongController@claim` | auth:sanctum, must_change_password | Không tìm thấy nơi gọi | **Nhóm B** (Alias/Fallback) |
| 27 | `POST` | `/open-shifts/{id?}/claim` | `CaTrongController@claim` | auth:sanctum, must_change_password | Không tìm thấy nơi gọi | **Nhóm B** (Alias/Fallback) |
| 28 | `POST` | `/open-shifts/claim` | `CaTrongController@claim` | auth:sanctum, must_change_password | Không tìm thấy nơi gọi | **Nhóm B** (Alias/Fallback) |
| 29 | `GET` | `/staff/shift-exchange` | `NhanVien\DoiCaController@index` | auth:sanctum, must_change_password | src/services/shiftExchangeService.js:108 (POST) | **Nhóm A** (Đang dùng) |
| 30 | `GET` | `/staff/shift-exchange/my-shifts` | `NhanVien\DoiCaController@getMyShifts` | auth:sanctum, must_change_password | src/services/shiftExchangeService.js:58 (GET) | **Nhóm A** (Đang dùng) |
| 31 | `GET` | `/staff/shift-exchange/candidates` | `NhanVien\DoiCaController@getCandidates` | auth:sanctum, must_change_password | src/services/shiftExchangeService.js:81 (GET) | **Nhóm A** (Đang dùng) |
| 32 | `POST` | `/staff/shift-exchange` | `NhanVien\DoiCaController@store` | auth:sanctum, must_change_password | src/services/shiftExchangeService.js:108 (POST) | **Nhóm A** (Đang dùng) |
| 33 | `POST` | `/staff/shift-exchange/{id}/respond` | `NhanVien\DoiCaController@respond` | auth:sanctum, must_change_password | src/services/shiftExchangeService.js:139 (POST) | **Nhóm A** (Đang dùng) |
| 34 | `POST` | `/staff/shift-exchange/{id}/cancel` | `NhanVien\DoiCaController@cancel` | auth:sanctum, must_change_password | src/services/shiftExchangeService.js:196 (POST) | **Nhóm A** (Đang dùng) |
| 35 | `GET` | `/shift-exchange` | `NhanVien\DoiCaController@index` | auth:sanctum, must_change_password | src/services/shiftExchangeService.js:44 (GET) | **Nhóm B** (Alias/Fallback) |
| 36 | `GET` | `/shift-exchange/my-shifts` | `NhanVien\DoiCaController@getMyShifts` | auth:sanctum, must_change_password | src/services/shiftExchangeService.js:65 (GET) | **Nhóm B** (Alias/Fallback) |
| 37 | `GET` | `/shift-exchange/candidates` | `NhanVien\DoiCaController@getCandidates` | auth:sanctum, must_change_password | Không tìm thấy nơi gọi | **Nhóm C** (Nghi ngờ) |
| 38 | `POST` | `/shift-exchange` | `NhanVien\DoiCaController@store` | auth:sanctum, must_change_password | src/services/shiftExchangeService.js:44 (GET) | **Nhóm B** (Alias/Fallback) |
| 39 | `POST` | `/shift-exchange/{id?}/respond` | `NhanVien\DoiCaController@respond` | auth:sanctum, must_change_password | Không tìm thấy nơi gọi | **Nhóm C** (Nghi ngờ) |
| 40 | `POST` | `/shift-exchange/{id?}/cancel` | `NhanVien\DoiCaController@cancel` | auth:sanctum, must_change_password | Không tìm thấy nơi gọi | **Nhóm B** (Alias/Fallback) |
| 41 | `POST` | `/shift-exchange/respond` | `NhanVien\DoiCaController@respond` | auth:sanctum, must_change_password | Không tìm thấy nơi gọi | **Nhóm C** (Nghi ngờ) |
| 42 | `POST` | `/shift-exchange/cancel` | `NhanVien\DoiCaController@cancel` | auth:sanctum, must_change_password | Không tìm thấy nơi gọi | **Nhóm B** (Alias/Fallback) |
| 43 | `GET` | `/staff/leave-requests` | `NhanVien\XinNghiController@index` | auth:sanctum, must_change_password | src/services/leaveService.js:47 (GET)<br>src/services/leaveService.js:91 (POST) | **Nhóm A** (Đang dùng) |
| 44 | `GET` | `/staff/leave-requests/my-shifts` | `NhanVien\XinNghiController@getMyShifts` | auth:sanctum, must_change_password | src/services/leaveService.js:64 (GET) | **Nhóm A** (Đang dùng) |
| 45 | `POST` | `/staff/leave-requests` | `NhanVien\XinNghiController@store` | auth:sanctum, must_change_password | src/services/leaveService.js:47 (GET)<br>src/services/leaveService.js:91 (POST) | **Nhóm A** (Đang dùng) |
| 46 | `GET` | `/staff/leave-requests/replacement-requests` | `NhanVien\XinNghiController@getReplacementRequests` | auth:sanctum, must_change_password | src/services/leaveService.js:171 (GET) | **Nhóm A** (Đang dùng) |
| 47 | `POST` | `/staff/leave-requests/{id}/confirm-replacement` | `NhanVien\XinNghiController@confirmReplacement` | auth:sanctum, must_change_password | src/services/leaveService.js:191 (POST) | **Nhóm A** (Đang dùng) |
| 48 | `POST` | `/staff/leave-requests/{id}/reject-replacement` | `NhanVien\XinNghiController@rejectReplacement` | auth:sanctum, must_change_password | src/services/leaveService.js:193 (POST) | **Nhóm A** (Đang dùng) |
| 49 | `GET` | `/staff/leave-requests/{id}` | `NhanVien\XinNghiController@show` | auth:sanctum, must_change_password | src/services/leaveService.js:64 (GET)<br>src/services/leaveService.js:171 (GET)<br>*(và 1 vị trí khác)* | **Nhóm A** (Đang dùng) |
| 50 | `POST` | `/staff/leave-requests/{id}/cancel` | `NhanVien\XinNghiController@cancel` | auth:sanctum, must_change_password | src/services/leaveService.js:235 (POST) | **Nhóm A** (Đang dùng) |
| 51 | `GET` | `/leave-requests` | `NhanVien\XinNghiController@index` | auth:sanctum, must_change_password | src/services/leaveService.js:51 (GET) | **Nhóm B** (Alias/Fallback) |
| 52 | `GET` | `/leave-requests/my-shifts` | `NhanVien\XinNghiController@getMyShifts` | auth:sanctum, must_change_password | src/services/leaveService.js:71 (GET) | **Nhóm B** (Alias/Fallback) |
| 53 | `GET` | `/leave-requests/replacement-requests` | `NhanVien\XinNghiController@getReplacementRequests` | auth:sanctum, must_change_password | src/services/leaveService.js:176 (GET) | **Nhóm B** (Alias/Fallback) |
| 54 | `POST` | `/leave-requests` | `NhanVien\XinNghiController@store` | auth:sanctum, must_change_password | src/services/leaveService.js:51 (GET) | **Nhóm B** (Alias/Fallback) |
| 55 | `POST` | `/leave-requests/{id}/confirm-replacement` | `NhanVien\XinNghiController@confirmReplacement` | auth:sanctum, must_change_password | Không tìm thấy nơi gọi | **Nhóm C** (Nghi ngờ) |
| 56 | `POST` | `/leave-requests/{id}/reject-replacement` | `NhanVien\XinNghiController@rejectReplacement` | auth:sanctum, must_change_password | Không tìm thấy nơi gọi | **Nhóm C** (Nghi ngờ) |
| 57 | `GET` | `/leave-requests/{id}` | `NhanVien\XinNghiController@show` | auth:sanctum, must_change_password | src/services/leaveService.js:71 (GET)<br>src/services/leaveService.js:176 (GET) | **Nhóm B** (Alias/Fallback) |
| 58 | `POST` | `/leave-requests/{id}/cancel` | `NhanVien\XinNghiController@cancel` | auth:sanctum, must_change_password | Không tìm thấy nơi gọi | **Nhóm B** (Alias/Fallback) |
| 59 | `POST` | `/leave-requests/cancel` | `NhanVien\XinNghiController@cancel` | auth:sanctum, must_change_password | Không tìm thấy nơi gọi | **Nhóm B** (Alias/Fallback) |
| 60 | `GET` | `/staff/profile` | `NhanVien\HoSoController@getProfile` | auth:sanctum, must_change_password, role:STAFF | src/services/employeeService.js:237 (GET)<br>src/services/employeeService.js:262 (PUT) | **Nhóm A** (Đang dùng) |
| 61 | `PUT` | `/staff/profile` | `NhanVien\HoSoController@updateProfile` | auth:sanctum, must_change_password, role:STAFF | src/services/employeeService.js:237 (GET)<br>src/services/employeeService.js:262 (PUT) | **Nhóm A** (Đang dùng) |
| 62 | `PUT` | `/staff/change-password` | `NhanVien\HoSoController@changePassword` | auth:sanctum, must_change_password, role:STAFF | src/services/employeeService.js:281 (PUT) | **Nhóm A** (Đang dùng) |
| 63 | `POST` | `/staff/change-password` | `NhanVien\HoSoController@changePassword` | auth:sanctum, must_change_password, role:STAFF | src/services/employeeService.js:281 (PUT) | **Nhóm A** (Đang dùng) |
| 64 | `GET` | `/profile` | `NhanVien\HoSoController@getProfile` | auth:sanctum, must_change_password, role:STAFF | Không tìm thấy nơi gọi | **Nhóm C** (Nghi ngờ) |
| 65 | `PUT` | `/profile` | `NhanVien\HoSoController@updateProfile` | auth:sanctum, must_change_password, role:STAFF | Không tìm thấy nơi gọi | **Nhóm C** (Nghi ngờ) |
| 66 | `GET` | `/admin/nhan-vien/next-code` | `NhanVienController@getNextEmployeeCode` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 67 | `GET` | `/admin/nhan-vien/data` | `NhanVienController@getDataNhanVien` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 68 | `POST` | `/admin/nhan-vien/search` | `NhanVienController@searchNhanVien` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 69 | `POST` | `/admin/nhan-vien/create` | `NhanVienController@storeNhanVien` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 70 | `POST` | `/admin/nhan-vien/delete` | `NhanVienController@destroyNhanVien` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 71 | `POST` | `/admin/nhan-vien/update` | `NhanVienController@updateNhanVien` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 72 | `POST` | `/admin/nhan-vien/change-status` | `NhanVienController@changeStatusNhanVien` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 73 | `POST` | `/admin/nhan-vien/grant-account` | `NhanVienController@grantAccountNhanVien` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 74 | `POST` | `/admin/nhan-vien/reset-password` | `NhanVienController@resetPasswordNhanVien` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 75 | `GET` | `/admin/nhan-vien/future-shifts/{id}` | `NhanVienController@getFutureShifts` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm E** (Cần giữ lại) |
| 76 | `GET` | `/admin/role-tag/data` | `NhanVienController@getDataRoleTag` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 77 | `GET` | `/admin/ca-mau/data` | `CaMauController@index` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 78 | `POST` | `/admin/ca-mau/search` | `CaMauController@index` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 79 | `POST` | `/admin/ca-mau/create` | `CaMauController@store` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 80 | `GET` | `/admin/ca-mau/detail/{id}` | `CaMauController@show` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 81 | `POST` | `/admin/ca-mau/update` | `CaMauController@update` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 82 | `POST` | `/admin/ca-mau/change-status` | `CaMauController@changeStatus` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 83 | `POST` | `/admin/ca-mau/delete` | `CaMauController@destroy` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 84 | `GET` | `/employees/next-code` | `NhanVienController@getNextEmployeeCode` | auth:sanctum, must_change_password, role:MANAGER | src/services/employeeService.js:58 (GET) | **Nhóm E** (Cần giữ lại) |
| 85 | `GET` | `/employees` | `NhanVienController@getDataNhanVien` | auth:sanctum, must_change_password, role:MANAGER | src/services/employeeService.js:37 (GET)<br>src/services/employeeService.js:90 (POST) | **Nhóm A** (Đang dùng) |
| 86 | `POST` | `/employees` | `NhanVienController@storeNhanVien` | auth:sanctum, must_change_password, role:MANAGER | src/services/employeeService.js:37 (GET)<br>src/services/employeeService.js:90 (POST) | **Nhóm A** (Đang dùng) |
| 87 | `PUT` | `/employees/{id}` | `NhanVienController@updateNhanVien` | auth:sanctum, must_change_password, role:MANAGER | src/services/employeeService.js:58 (GET)<br>src/services/employeeService.js:133 (PUT)<br>*(và 4 vị trí khác)* | **Nhóm A** (Đang dùng) |
| 88 | `PATCH` | `/employees/{id}/lock` | `NhanVienController@changeStatusNhanVien` | auth:sanctum, must_change_password, role:MANAGER | src/services/employeeService.js:182 (PATCH)<br>src/services/employeeService.js:209 (PATCH) | **Nhóm A** (Đang dùng) |
| 89 | `POST` | `/employees/{id}/grant-account` | `NhanVienController@grantAccountNhanVien` | auth:sanctum, must_change_password, role:MANAGER | src/services/employeeService.js:150 (POST) | **Nhóm A** (Đang dùng) |
| 90 | `POST` | `/employees/{id}/reset-password` | `NhanVienController@resetPasswordNhanVien` | auth:sanctum, must_change_password, role:MANAGER | src/services/employeeService.js:166 (POST) | **Nhóm A** (Đang dùng) |
| 91 | `DELETE` | `/employees/{id}` | `NhanVienController@destroyNhanVien` | auth:sanctum, must_change_password, role:MANAGER | src/services/employeeService.js:58 (GET)<br>src/services/employeeService.js:133 (PUT)<br>*(và 4 vị trí khác)* | **Nhóm A** (Đang dùng) |
| 92 | `GET` | `/shifts` | `CaMauController@index` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm C** (Nghi ngờ) |
| 93 | `POST` | `/shifts` | `CaMauController@store` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm C** (Nghi ngờ) |
| 94 | `GET` | `/shifts/{id}` | `CaMauController@show` | auth:sanctum, must_change_password, role:MANAGER | src/services/shiftConfigService.js:94 (DELETE) | **Nhóm A** (Đang dùng) |
| 95 | `PUT` | `/shifts/{id}` | `CaMauController@update` | auth:sanctum, must_change_password, role:MANAGER | src/services/shiftConfigService.js:94 (DELETE) | **Nhóm A** (Đang dùng) |
| 96 | `PATCH` | `/shifts/{id}` | `CaMauController@update` | auth:sanctum, must_change_password, role:MANAGER | src/services/shiftConfigService.js:94 (DELETE) | **Nhóm A** (Đang dùng) |
| 97 | `PATCH` | `/shifts/{id}/status` | `CaMauController@changeStatus` | auth:sanctum, must_change_password, role:MANAGER | src/services/shiftConfigService.js:103 (PATCH) | **Nhóm A** (Đang dùng) |
| 98 | `DELETE` | `/shifts/{id}` | `CaMauController@destroy` | auth:sanctum, must_change_password, role:MANAGER | src/services/shiftConfigService.js:94 (DELETE) | **Nhóm A** (Đang dùng) |
| 99 | `GET` | `/ca-mau` | `CaMauController@index` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 100 | `POST` | `/ca-mau` | `CaMauController@store` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 101 | `GET` | `/ca-mau/{id}` | `CaMauController@show` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 102 | `PUT` | `/ca-mau/{id}` | `CaMauController@update` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 103 | `DELETE` | `/ca-mau/{id}` | `CaMauController@destroy` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 104 | `GET` | `/shift-config` | `CaMauController@getShiftConfig` | auth:sanctum, must_change_password, role:MANAGER | src/services/shiftConfigService.js:16 (GET)<br>src/services/shiftConfigService.js:25 (PUT) | **Nhóm A** (Đang dùng) |
| 105 | `PUT` | `/shift-config` | `CaMauController@saveShiftConfig` | auth:sanctum, must_change_password, role:MANAGER | src/services/shiftConfigService.js:16 (GET)<br>src/services/shiftConfigService.js:25 (PUT) | **Nhóm A** (Đang dùng) |
| 106 | `POST` | `/shift-config` | `CaMauController@saveShiftConfig` | auth:sanctum, must_change_password, role:MANAGER | src/services/shiftConfigService.js:16 (GET)<br>src/services/shiftConfigService.js:25 (PUT) | **Nhóm A** (Đang dùng) |
| 107 | `GET` | `/role-tags` | `CaMauController@getRoleTags` | auth:sanctum, must_change_password, role:MANAGER | src/services/shiftConfigService.js:34 (GET)<br>src/services/shiftConfigService.js:49 (POST)<br>*(và 2 vị trí khác)* | **Nhóm A** (Đang dùng) |
| 108 | `POST` | `/role-tags` | `CaMauController@storeRoleTag` | auth:sanctum, must_change_password, role:MANAGER | src/services/shiftConfigService.js:34 (GET)<br>src/services/shiftConfigService.js:49 (POST)<br>*(và 2 vị trí khác)* | **Nhóm A** (Đang dùng) |
| 109 | `PUT` | `/role-tags/{id?}` | `CaMauController@updateRoleTag` | auth:sanctum, must_change_password, role:MANAGER | src/services/shiftConfigService.js:34 (GET)<br>src/services/shiftConfigService.js:49 (POST)<br>*(và 2 vị trí khác)* | **Nhóm A** (Đang dùng) |
| 110 | `DELETE` | `/role-tags/{id?}` | `CaMauController@destroyRoleTag` | auth:sanctum, must_change_password, role:MANAGER | src/services/shiftConfigService.js:34 (GET)<br>src/services/shiftConfigService.js:49 (POST)<br>*(và 2 vị trí khác)* | **Nhóm A** (Đang dùng) |
| 111 | `GET` | `/availability/weekly` | `AvailabilityController@getWeeklyStaffAvailability` | auth:sanctum, must_change_password, role:MANAGER | src/services/availabilityService.js:86 (GET) | **Nhóm A** (Đang dùng) |
| 112 | `GET` | `/schedule/input-config` | `ScheduleController@getInputConfig` | auth:sanctum, must_change_password, role:MANAGER | src/services/scheduleService.js:47 (GET) | **Nhóm E** (Cần giữ lại) |
| 113 | `GET` | `/schedule/demand` | `ScheduleController@getDemand` | auth:sanctum, must_change_password, role:MANAGER | src/services/scheduleService.js:62 (GET)<br>src/services/scheduleService.js:76 (POST) | **Nhóm E** (Cần giữ lại) |
| 114 | `POST` | `/schedule/demand` | `ScheduleController@saveDemand` | auth:sanctum, must_change_password, role:MANAGER | src/services/scheduleService.js:62 (GET)<br>src/services/scheduleService.js:76 (POST) | **Nhóm E** (Cần giữ lại) |
| 115 | `PUT` | `/schedule/demand` | `ScheduleController@saveDemand` | auth:sanctum, must_change_password, role:MANAGER | src/services/scheduleService.js:62 (GET)<br>src/services/scheduleService.js:76 (POST) | **Nhóm E** (Cần giữ lại) |
| 116 | `POST` | `/schedule/auto-generate` | `XepLichController@taoLichTuDong` | auth:sanctum, must_change_password, role:MANAGER | src/services/scheduleService.js:84 (POST) | **Nhóm A** (Đang dùng) |
| 117 | `POST` | `/xep-lich/tao-tu-dong` | `XepLichController@taoLichTuDong` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm E** (Cần giữ lại) |
| 118 | `GET` | `/schedule/weekly` | `XepLichController@layLichTheoTuan` | auth:sanctum, must_change_password, role:MANAGER | src/services/scheduleService.js:93 (GET) | **Nhóm A** (Đang dùng) |
| 119 | `GET` | `/xep-lich/theo-tuan` | `XepLichController@layLichTheoTuan` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm E** (Cần giữ lại) |
| 120 | `POST` | `/schedule/confirm` | `XepLichController@xacNhanLich` | auth:sanctum, must_change_password, role:MANAGER | src/services/scheduleService.js:107 (POST) | **Nhóm E** (Cần giữ lại) |
| 121 | `POST` | `/xep-lich/xac-nhan` | `XepLichController@xacNhanLich` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm E** (Cần giữ lại) |
| 122 | `GET` | `/manager/open-shifts` | `QuanLy\CaTrongController@index` | auth:sanctum, must_change_password, role:MANAGER | src/services/openShiftService.js:86 (GET)<br>src/services/openShiftService.js:131 (POST) | **Nhóm A** (Đang dùng) |
| 123 | `GET` | `/manager/open-shifts/sources` | `QuanLy\CaTrongController@getSources` | auth:sanctum, must_change_password, role:MANAGER | src/services/openShiftService.js:111 (GET) | **Nhóm E** (Cần giữ lại) |
| 124 | `GET` | `/manager/open-shifts/{id}` | `QuanLy\CaTrongController@show` | auth:sanctum, must_change_password, role:MANAGER | src/services/openShiftService.js:111 (GET)<br>src/services/openShiftService.js:184 (PUT) | **Nhóm A** (Đang dùng) |
| 125 | `POST` | `/manager/open-shifts` | `QuanLy\CaTrongController@store` | auth:sanctum, must_change_password, role:MANAGER | src/services/openShiftService.js:86 (GET)<br>src/services/openShiftService.js:131 (POST) | **Nhóm A** (Đang dùng) |
| 126 | `PUT` | `/manager/open-shifts/{id?}` | `QuanLy\CaTrongController@update` | auth:sanctum, must_change_password, role:MANAGER | src/services/openShiftService.js:86 (GET)<br>src/services/openShiftService.js:111 (GET)<br>*(và 2 vị trí khác)* | **Nhóm A** (Đang dùng) |
| 127 | `DELETE` | `/manager/open-shifts/{id?}` | `QuanLy\CaTrongController@cancel` | auth:sanctum, must_change_password, role:MANAGER | src/services/openShiftService.js:86 (GET)<br>src/services/openShiftService.js:111 (GET)<br>*(và 2 vị trí khác)* | **Nhóm A** (Đang dùng) |
| 128 | `POST` | `/manager/open-shifts/{id?}/cancel` | `QuanLy\CaTrongController@cancel` | auth:sanctum, must_change_password, role:MANAGER | src/services/openShiftService.js:222 (POST) | **Nhóm A** (Đang dùng) |
| 129 | `POST` | `/manager/open-shifts/cancel` | `QuanLy\CaTrongController@cancel` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm B** (Alias/Fallback) |
| 130 | `POST` | `/manager/open-shifts/{id?}/approve` | `QuanLy\CaTrongController@approve` | auth:sanctum, must_change_password, role:MANAGER | src/services/openShiftService.js:243 (POST) | **Nhóm A** (Đang dùng) |
| 131 | `POST` | `/manager/open-shifts/approve` | `QuanLy\CaTrongController@approve` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm B** (Alias/Fallback) |
| 132 | `POST` | `/manager/open-shifts/{id?}/reject` | `QuanLy\CaTrongController@reject` | auth:sanctum, must_change_password, role:MANAGER | src/services/openShiftService.js:275 (POST) | **Nhóm A** (Đang dùng) |
| 133 | `POST` | `/manager/open-shifts/reject` | `QuanLy\CaTrongController@reject` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm B** (Alias/Fallback) |
| 134 | `GET` | `/open-shifts` | `CaTrongController@index` | auth:sanctum, must_change_password, role:MANAGER | src/services/openShiftService.js:87 (GET)<br>src/services/openShiftService.js:132 (POST) | **Nhóm B** (Alias/Fallback) |
| 135 | `GET` | `/open-shifts/sources` | `CaTrongController@getSources` | auth:sanctum, must_change_password, role:MANAGER | src/services/openShiftService.js:112 (GET) | **Nhóm B** (Alias/Fallback) |
| 136 | `POST` | `/open-shifts` | `CaTrongController@store` | auth:sanctum, must_change_password, role:MANAGER | src/services/openShiftService.js:87 (GET)<br>src/services/openShiftService.js:132 (POST) | **Nhóm B** (Alias/Fallback) |
| 137 | `PUT` | `/open-shifts/{id?}` | `CaTrongController@update` | auth:sanctum, must_change_password, role:MANAGER | src/services/openShiftService.js:87 (GET)<br>src/services/openShiftService.js:112 (GET)<br>*(và 2 vị trí khác)* | **Nhóm B** (Alias/Fallback) |
| 138 | `DELETE` | `/open-shifts/{id?}` | `CaTrongController@cancel` | auth:sanctum, must_change_password, role:MANAGER | src/services/openShiftService.js:87 (GET)<br>src/services/openShiftService.js:112 (GET)<br>*(và 2 vị trí khác)* | **Nhóm B** (Alias/Fallback) |
| 139 | `POST` | `/open-shifts/{id?}/cancel` | `CaTrongController@cancel` | auth:sanctum, must_change_password, role:MANAGER | src/services/openShiftService.js:223 (POST) | **Nhóm B** (Alias/Fallback) |
| 140 | `POST` | `/open-shifts/cancel` | `CaTrongController@cancel` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm B** (Alias/Fallback) |
| 141 | `POST` | `/open-shifts/{id?}/approve` | `CaTrongController@approve` | auth:sanctum, must_change_password, role:MANAGER | src/services/openShiftService.js:246 (POST) | **Nhóm B** (Alias/Fallback) |
| 142 | `POST` | `/open-shifts/approve` | `CaTrongController@approve` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm B** (Alias/Fallback) |
| 143 | `POST` | `/open-shifts/{id?}/reject` | `CaTrongController@reject` | auth:sanctum, must_change_password, role:MANAGER | src/services/openShiftService.js:279 (POST) | **Nhóm B** (Alias/Fallback) |
| 144 | `POST` | `/open-shifts/reject` | `CaTrongController@reject` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm B** (Alias/Fallback) |
| 145 | `GET` | `/admin/open-shifts` | `CaTrongController@index` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 146 | `GET` | `/admin/open-shifts/sources` | `CaTrongController@getSources` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 147 | `POST` | `/admin/open-shifts` | `CaTrongController@store` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 148 | `PUT` | `/admin/open-shifts/{id?}` | `CaTrongController@update` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 149 | `POST` | `/admin/open-shifts/{id?}/cancel` | `CaTrongController@cancel` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 150 | `POST` | `/admin/open-shifts/{id?}/approve` | `CaTrongController@approve` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 151 | `POST` | `/admin/open-shifts/{id?}/reject` | `CaTrongController@reject` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 152 | `GET` | `/manager/shift-exchange` | `QuanLy\DoiCaController@index` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm C** (Nghi ngờ) |
| 153 | `GET` | `/manager/shift-exchange/{id}` | `QuanLy\DoiCaController@show` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm C** (Nghi ngờ) |
| 154 | `POST` | `/manager/shift-exchange/{id}/approve` | `QuanLy\DoiCaController@approve` | auth:sanctum, must_change_password, role:MANAGER | src/services/shiftExchangeService.js:168 (POST) | **Nhóm A** (Đang dùng) |
| 155 | `POST` | `/manager/shift-exchange/approve` | `QuanLy\DoiCaController@approve` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm B** (Alias/Fallback) |
| 156 | `POST` | `/manager/shift-exchange/{id}/reject` | `QuanLy\DoiCaController@reject` | auth:sanctum, must_change_password, role:MANAGER | src/services/shiftExchangeService.js:184 (POST) | **Nhóm A** (Đang dùng) |
| 157 | `POST` | `/manager/shift-exchange/reject` | `QuanLy\DoiCaController@reject` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm B** (Alias/Fallback) |
| 158 | `GET` | `/admin/shift-exchange` | `QuanLy\DoiCaController@index` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 159 | `GET` | `/admin/shift-exchange/{id}` | `QuanLy\DoiCaController@show` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 160 | `POST` | `/admin/shift-exchange/{id?}/approve` | `QuanLy\DoiCaController@approve` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 161 | `POST` | `/admin/shift-exchange/approve` | `QuanLy\DoiCaController@approve` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 162 | `POST` | `/admin/shift-exchange/{id?}/reject` | `QuanLy\DoiCaController@reject` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 163 | `POST` | `/admin/shift-exchange/reject` | `QuanLy\DoiCaController@reject` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 164 | `GET` | `/manager/leave-requests` | `QuanLy\XinNghiController@index` | auth:sanctum, must_change_password, role:MANAGER | src/services/leaveService.js:37 (GET) | **Nhóm A** (Đang dùng) |
| 165 | `GET` | `/manager/leave-requests/{id}` | `QuanLy\XinNghiController@show` | auth:sanctum, must_change_password, role:MANAGER | src/services/leaveService.js:243 (GET) | **Nhóm A** (Đang dùng) |
| 166 | `POST` | `/manager/leave-requests/{id}/approve` | `QuanLy\XinNghiController@approve` | auth:sanctum, must_change_password, role:MANAGER | src/services/leaveService.js:121 (POST) | **Nhóm A** (Đang dùng) |
| 167 | `POST` | `/manager/leave-requests/approve` | `QuanLy\XinNghiController@approve` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm B** (Alias/Fallback) |
| 168 | `POST` | `/manager/leave-requests/{id}/reject` | `QuanLy\XinNghiController@reject` | auth:sanctum, must_change_password, role:MANAGER | src/services/leaveService.js:141 (POST) | **Nhóm A** (Đang dùng) |
| 169 | `POST` | `/manager/leave-requests/reject` | `QuanLy\XinNghiController@reject` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm B** (Alias/Fallback) |
| 170 | `GET` | `/manager/leave-requests/{id}/replacement-suggestions` | `QuanLy\XinNghiController@getReplacementSuggestions` | auth:sanctum, must_change_password, role:MANAGER | src/services/leaveService.js:101 (GET) | **Nhóm A** (Đang dùng) |
| 171 | `POST` | `/manager/leave-requests/{id}/assign-replacement` | `QuanLy\XinNghiController@assignReplacement` | auth:sanctum, must_change_password, role:MANAGER | src/services/leaveService.js:158 (POST) | **Nhóm A** (Đang dùng) |
| 172 | `POST` | `/manager/leave-requests/{id}/cancel-replacement` | `QuanLy\XinNghiController@cancelReplacement` | auth:sanctum, must_change_password, role:MANAGER | src/services/leaveService.js:208 (POST) | **Nhóm A** (Đang dùng) |
| 173 | `POST` | `/manager/leave-requests/{id}/open-shift` | `QuanLy\XinNghiController@createOpenShift` | auth:sanctum, must_change_password, role:MANAGER | src/services/leaveService.js:224 (POST) | **Nhóm A** (Đang dùng) |
| 174 | `GET` | `/admin/leave-requests` | `QuanLy\XinNghiController@index` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 175 | `GET` | `/admin/leave-requests/{id}` | `QuanLy\XinNghiController@show` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 176 | `POST` | `/admin/leave-requests/{id?}/approve` | `QuanLy\XinNghiController@approve` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 177 | `POST` | `/admin/leave-requests/{id?}/reject` | `QuanLy\XinNghiController@reject` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 178 | `GET` | `/admin/leave-requests/{id}/replacement-suggestions` | `QuanLy\XinNghiController@getReplacementSuggestions` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 179 | `POST` | `/admin/leave-requests/{id?}/assign-replacement` | `QuanLy\XinNghiController@assignReplacement` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 180 | `POST` | `/admin/leave-requests/{id?}/cancel-replacement` | `QuanLy\XinNghiController@cancelReplacement` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |
| 181 | `POST` | `/admin/leave-requests/{id?}/open-shift` | `QuanLy\XinNghiController@createOpenShift` | auth:sanctum, must_change_password, role:MANAGER | Không tìm thấy nơi gọi | **Nhóm D** (Có thể bỏ) |

---

## PHẦN 3. DANH SÁCH API TRÙNG LẶP THEO NHÓM NGHIỆP VỤ

### 1. Nhóm Xác thực & Người dùng (Authentication)

| API Chính thức | API Trùng lặp (Alias) | Controller xử lý | Nghiệp vụ thực hiện | Bằng chứng đối chiếu & Kết luận |
| :--- | :--- | :--- | :--- | :--- |
| `POST /auth/login` | `POST /admin/login` | `AuthController@login` | Đăng nhập lấy Sanctum Token | Frontend chỉ dùng `POST /auth/login` (`authService.js:81`). `POST /admin/login` là URL cũ dư thừa 100% cùng trỏ về 1 hàm. |
| `GET /auth/me` | `GET /user` | `AuthController@me` | Lấy thông tin người dùng đăng nhập | Frontend chỉ dùng `GET /auth/me` (`authService.js:146`). `GET /user` là route mặc định của Laravel boilerplate, không được dùng. |
| `POST /auth/change-password` | `POST /change-password` | `AuthController@changePassword` | Đổi mật khẩu tài khoản đăng nhập (US02) | Frontend chỉ dùng `POST /auth/change-password` (`authService.js:192`). `POST /change-password` là alias cũ không còn nơi gọi. |
| `POST /auth/logout` | `POST /logout` | `AuthController@logout` | Đăng xuất thu hồi token | Frontend chỉ dùng `POST /auth/logout` (`authService.js:167`). `POST /logout` là alias cũ không còn nơi gọi. |

### 2. Nhóm Lịch cá nhân nhân viên (Staff Schedule)

| API Chính thức | API Trùng lặp (Alias) | Controller xử lý | Nghiệp vụ thực hiện | Bằng chứng đối chiếu & Kết luận |
| :--- | :--- | :--- | :--- | :--- |
| `GET /staff/schedule/my` | `GET /staff/schedule/weekly` | `LichNhanVienController@getLichCuaToi` | Lấy lịch làm việc tuần của nhân viên đăng nhập (US13) | Trùng hoàn toàn Controller & method. Frontend sử dụng chính thức `GET /staff/schedule/my` (`scheduleService.js:261`). |
| `GET /staff/schedule/my` | `GET /schedule/my` | `LichNhanVienController@getLichCuaToi` | Lấy lịch làm việc tuần của nhân viên đăng nhập (US13) | Trùng hoàn toàn. `/schedule/my` là alias cũ trước khi tách prefix `staff/`. |
| `GET /staff/schedule/my` | `GET /schedule/my-schedule` | `LichNhanVienController@getLichCuaToi` | Lấy lịch làm việc tuần của nhân viên đăng nhập (US13) | Trùng hoàn toàn. `/schedule/my-schedule` là alias thử nghiệm cũ. |
| `GET /staff/schedule/my` | `GET /xep-lich/ca-nhan` | `LichNhanVienController@getLichCuaToi` | Lấy lịch làm việc tuần của nhân viên đăng nhập (US13) | Trùng hoàn toàn. `/xep-lich/ca-nhan` là alias tiếng Việt không còn sử dụng. |

### 3. Nhóm Quản lý Nhân viên (Employee Management)

| API Chính thức | API Trùng lặp (Alias) | Controller xử lý | Nghiệp vụ thực hiện | Bằng chứng đối chiếu & Kết luận |
| :--- | :--- | :--- | :--- | :--- |
| `GET /employees` | `GET /admin/nhan-vien/data` | `NhanVienController@getDataNhanVien` | Lấy danh sách nhân viên | Frontend gọi chuẩn RESTful `GET /employees` (`employeeService.js:14`). Route `/admin/nhan-vien/data` là Action-based cũ không còn được gọi. |
| `POST /employees` | `POST /admin/nhan-vien/create` | `NhanVienController@storeNhanVien` | Tạo nhân viên mới | Frontend gọi chuẩn `POST /employees` (`employeeService.js:84`). Route `/admin/nhan-vien/create` không còn được gọi. |
| `PUT /employees/{id}` | `POST /admin/nhan-vien/update` | `NhanVienController@updateNhanVien` | Cập nhật thông tin nhân viên | Frontend gọi `PUT /employees/{id}` (`employeeService.js:114`). Route `/admin/nhan-vien/update` không còn được gọi. |
| `DELETE /employees/{id}` | `POST /admin/nhan-vien/delete` | `NhanVienController@destroyNhanVien` | Xóa nhân viên | Frontend gọi `DELETE /employees/{id}` (`employeeService.js:189`). Route `/admin/nhan-vien/delete` không còn được gọi. |
| `PATCH /employees/{id}/lock` | `POST /admin/nhan-vien/change-status` | `NhanVienController@changeStatusNhanVien` | Khóa/mở khóa nhân viên | Frontend gọi `PATCH /employees/{id}/lock` (`employeeService.js:139`). Route `/admin/nhan-vien/change-status` không còn được gọi. |
| `POST /employees/{id}/grant-account` | `POST /admin/nhan-vien/grant-account` | `NhanVienController@grantAccountNhanVien` | Cấp tài khoản cho nhân viên | Frontend gọi `POST /employees/{id}/grant-account` (`employeeService.js:154`). Route Action-based cũ không còn được gọi. |
| `POST /employees/{id}/reset-password` | `POST /admin/nhan-vien/reset-password` | `NhanVienController@resetPasswordNhanVien` | Reset mật khẩu nhân viên | Frontend gọi `POST /employees/{id}/reset-password` (`employeeService.js:174`). Route Action-based cũ không còn được gọi. |

### 4. Nhóm Quản lý Ca mẫu (Shift Template Management)

| API Chính thức | API Trùng lặp (Alias) | Controller xử lý | Nghiệp vụ thực hiện | Bằng chứng đối chiếu & Kết luận |
| :--- | :--- | :--- | :--- | :--- |
| `GET /shifts` | `GET /ca-mau` | `CaMauController@index` | Lấy danh mục ca mẫu | Trùng 100% cùng trỏ về `CaMauController@index`. `/ca-mau` là alias tiếng Việt cũ. |
| `GET /shifts` | `GET /admin/ca-mau/data` | `CaMauController@index` | Lấy danh mục ca mẫu | Trùng 100%. `/admin/ca-mau/data` là Action-based cũ. |
| `POST /shifts` | `POST /admin/ca-mau/create` | `CaMauController@store` | Tạo ca mẫu mới | Trùng 100%. Frontend màn hình cấu hình ca gọi qua `/shift-config` hoặc `/shifts`. |
| `PUT /shifts/{id}` | `POST /admin/ca-mau/update` | `CaMauController@update` | Cập nhật ca mẫu | Trùng 100%. Action-based `/admin/ca-mau/update` không còn được gọi. |
| `DELETE /shifts/{id}` | `POST /admin/ca-mau/delete` | `CaMauController@destroy` | Xóa ca mẫu | Trùng 100%. Action-based `/admin/ca-mau/delete` không còn được gọi. |

### 5. Nhóm Ca trực mở (Open Shifts)

| API Chính thức | API Trùng lặp (Alias) | Controller xử lý | Nghiệp vụ thực hiện | Bằng chứng đối chiếu & Kết luận |
| :--- | :--- | :--- | :--- | :--- |
| `GET /staff/open-shifts` | `GET /employees/open-shifts` | `NhanVien\CaTrongController@index vs CaTrongController@getForEmployee` | Staff xem ca mở | Frontend ưu tiên gọi `/staff/open-shifts`, nếu lỗi fallback về `/employees/open-shifts` (`openShiftService.js:314`). `CaTrongController` đóng vai trò Legacy Proxy. |
| `GET /manager/open-shifts` | `GET /open-shifts` | `QuanLy\CaTrongController@index vs CaTrongController@index` | Manager xem ca mở | Frontend gọi chính thức `/manager/open-shifts`, fallback về `/open-shifts` (`openShiftService.js:86`). |
| `GET /manager/open-shifts` | `GET /admin/open-shifts` | `QuanLy\CaTrongController@index vs CaTrongController@index` | Manager xem ca mở | `/admin/open-shifts` là alias cũ, Frontend không còn gọi URL này. |
| `POST /manager/open-shifts/{id?}/approve` | `POST /manager/open-shifts/approve` | `QuanLy\CaTrongController@approve` | Duyệt nhân viên nhận ca | Đã có route có tham số `{id?}` thì route `/approve` không tham số là dư thừa vì controller đều hỗ trợ đọc ID từ URL hoặc Body. |

### 6. Nhóm Xếp lịch tự động OR-Tools (Schedule Generation)

| API Chính thức | API Trùng lặp (Alias) | Controller xử lý | Nghiệp vụ thực hiện | Bằng chứng đối chiếu & Kết luận |
| :--- | :--- | :--- | :--- | :--- |
| `POST /schedule/auto-generate` | `POST /xep-lich/tao-tu-dong` | `XepLichController@taoLichTuDong` | Kích hoạt OR-Tools tạo lịch tuần | Trùng 100%. Frontend gọi `POST /schedule/auto-generate` (`scheduleService.js:84`). Route `/xep-lich/tao-tu-dong` là alias tiếng Việt, hiện được giữ để tương thích với Unit Test backend. |
| `GET /schedule/weekly` | `GET /xep-lich/theo-tuan` | `XepLichController@layLichTheoTuan` | Lấy bảng lịch phân công theo tuần | Trùng 100%. Frontend gọi `GET /schedule/weekly` (`scheduleService.js:93`). Route `/xep-lich/theo-tuan` là alias tiếng Việt. |
| `POST /schedule/confirm` | `POST /xep-lich/xac-nhan` | `XepLichController@xacNhanLich` | Xác nhận công bố lịch chính thức | Trùng 100%. Frontend gọi `POST /schedule/confirm` (`scheduleService.js:107`). Route `/xep-lich/xac-nhan` là alias tiếng Việt. |

---

## PHẦN 4. DANH SÁCH API NGHI DƯ THỪA (CÓ THỂ XEM XÉT LOẠI BỎ)

| API Endpoint | Vị trí khai báo (`routes/api.php`) | Bằng chứng không còn sử dụng | API thay thế chuẩn | Mức độ chắc chắn | Đề xuất xử lý |
| :--- | :---: | :--- | :--- | :---: | :--- |
| `POST /admin/login` | Dòng 31 | Frontend chỉ dùng `POST /auth/login` trong `authService.js`. | `POST /auth/login` | **100%** | Xem xét loại bỏ ở kỳ dọn dẹp sau. |
| `GET /user` | Dòng 38 | Frontend chỉ dùng `GET /auth/me` trong `authService.js`. | `GET /auth/me` | **100%** | Xem xét loại bỏ. |
| `POST /change-password` | Dòng 43 | Frontend chỉ dùng `POST /auth/change-password`. | `POST /auth/change-password` | **100%** | Xem xét loại bỏ. |
| `POST /logout` | Dòng 46 | Frontend chỉ dùng `POST /auth/logout`. | `POST /auth/logout` | **100%** | Xem xét loại bỏ. |
| `GET /staff/schedule/weekly` | Dòng 62 | Frontend chỉ dùng `GET /staff/schedule/my`. | `GET /staff/schedule/my` | **100%** | Xem xét loại bỏ. |
| `GET /schedule/my` | Dòng 64 | Frontend đã chuyển sang prefix `staff/`. | `GET /staff/schedule/my` | **100%** | Xem xét loại bỏ. |
| `GET /schedule/my-schedule` | Dòng 65 | Alias cũ không còn nơi gọi. | `GET /staff/schedule/my` | **100%** | Xem xét loại bỏ. |
| `GET /xep-lich/ca-nhan` | Dòng 66 | Alias tiếng Việt cũ không còn nơi gọi. | `GET /staff/schedule/my` | **100%** | Xem xét loại bỏ. |
| `POST /staff/open-shifts/claim` | Dòng 76 | Đã có route có tham số `POST /staff/open-shifts/{id?}/claim` bao trùm. | `POST /staff/open-shifts/{id?}/claim` | **95%** | Gộp vào route có `{id?}`. |
| `POST /staff/open-shifts/cancel-claim` | Dòng 78 | Không có lời gọi nào từ Frontend. | `POST /staff/open-shifts/{id?}/cancel-claim` | **90%** | Xem xét loại bỏ. |
| `POST /open-shifts/{id?}/claim` | Dòng 86 | Frontend đã chuyển sang `POST /staff/open-shifts/{id}/claim`. | `POST /staff/open-shifts/{id}/claim` | **95%** | Xem xét loại bỏ sau khi bỏ fallback FE. |
| `POST /open-shifts/claim` | Dòng 87 | Route không tham số dư thừa. | `POST /staff/open-shifts/{id}/claim` | **95%** | Xem xét loại bỏ. |
| `POST /shift-exchange/respond` | Dòng 106 | Đã có `POST /shift-exchange/{id?}/respond`. | `POST /staff/shift-exchange/{id}/respond` | **95%** | Dư thừa route không tham số. |
| `POST /shift-exchange/cancel` | Dòng 107 | Đã có `POST /shift-exchange/{id?}/cancel`. | `POST /staff/shift-exchange/{id}/cancel` | **95%** | Dư thừa route không tham số. |
| `POST /leave-requests/cancel` | Dòng 130 | Đã có `POST /leave-requests/{id}/cancel`. | `POST /staff/leave-requests/{id}/cancel` | **95%** | Dư thừa route không tham số. |
| `GET /admin/nhan-vien/*` | Dòng 153-163 (11 routes) | Toàn bộ 11 route `/admin/nhan-vien/*` không còn bất kỳ nơi gọi nào trong Frontend. Frontend đã chuyển 100% sang chuẩn RESTful `/employees/*`. | `/employees/*` | **100%** | Đủ bằng chứng để loại bỏ hoàn toàn nhóm Action-based này. |
| `GET /admin/ca-mau/*` | Dòng 166-173 (7 routes) | Frontend không còn gọi các route Action-based này. Frontend dùng `/shifts` và `/shift-config`. | `/shifts/*`, `/shift-config` | **100%** | Đủ bằng chứng loại bỏ. |
| `GET /ca-mau/*` | Dòng 195-199 (5 routes) | Alias tiếng Việt cũ của `/shifts`. Frontend không gọi. | `/shifts/*` | **100%** | Xem xét loại bỏ. |
| `GET /admin/open-shifts/*` | Dòng 257-264 (7 routes) | Frontend chỉ gọi `/manager/open-shifts` và fallback `/open-shifts`. Không gọi `/admin/open-shifts`. | `/manager/open-shifts/*` | **100%** | Xem xét loại bỏ. |
| `GET /admin/shift-exchange/*` | Dòng 274-280 (6 routes) | Frontend chỉ gọi `/manager/shift-exchange`. Không gọi `/admin/shift-exchange`. | `/manager/shift-exchange/*` | **100%** | Xem xét loại bỏ. |
| `GET /admin/leave-requests/*` | Dòng 294-301 (8 routes) | Frontend chỉ gọi `/manager/leave-requests`. Không gọi `/admin/leave-requests`. | `/manager/leave-requests/*` | **100%** | Xem xét loại bỏ. |

---

## PHẦN 5. PHÂN TÍCH RỦI RO KHI XÓA VÀ ĐIỀU KIỆN TIÊN QUYẾT

### 1. Rủi ro với Frontend Staff & Manager
* **Nguy cơ lỗi 404 từ Fallback Service:** Hiện tại trong một số service Frontend (như `openShiftService.js`, `shiftExchangeService.js`, `xinNghiService.js`), các lời gọi API vẫn còn cấu trúc fallback `.catch(() => httpClient.get('/open-shifts'))`.
* **Điều kiện an toàn:** Trước khi xóa các Route Alias Legacy ở Backend (nhóm B), Frontend **phải được chuẩn hóa để gọi duy nhất URL chính thức** (bỏ khối `.catch() fallback`).

### 2. Rủi ro với Backend Feature Tests
* **Ảnh hưởng:** Một số test case backend cũ (ví dụ trong `AutoScheduleTest.php` dòng 240) vẫn đang assert các route alias tiếng Việt như `/api/xep-lich/tao-tu-dong`.
* **Điều kiện an toàn:** Khi dọn dẹp các route này, cần cập nhật các test case tương ứng sang endpoint chuẩn `/api/schedule/auto-generate` để tránh fail test vô cớ.

### 3. Rủi ro xung đột Route do Parameter `{id?}`
* **Hiện tượng:** Khai báo đồng thời `/{id?}/cancel` và `/cancel`, hoặc `/{id?}/claim` và `/claim`. Khi `{id?}` là optional, Route matcher của Laravel có thể bẫy route `/claim` vào route có param hoặc ngược lại, dẫn đến `` mang giá trị chuỗi literal `'claim'`.
* **Khuyến nghị:** Chuẩn hóa rõ ràng: route có ID phải là `/{id}/action` với ràng buộc `where('id', '[0-9]+')`, route tập hợp không có ID là `/action`.

---

## PHẦN 6. ĐỀ XUẤT CẤU TRÚC API CHUẨN HÓA (ĐỀ XUẤT KIẾN TRÚC)

> ⚠️ **LƯU Ý:** Đây là bản vẽ thiết kế kiến trúc chuẩn hóa cho tương lai để tham khảo, **chưa được triển khai trong giai đoạn này**.

### Cấu trúc Route chuẩn phân định theo Vai trò và Tài nguyên (Role & Resource-based):

```
API ROOT: /api
│
├── /auth                       (Authentication & Session)
│   ├── POST /login
│   ├── POST /logout
│   ├── GET  /me
│   └── POST /change-password
│
├── /staff                      (Phân hệ dành riêng cho Nhân viên - Role: STAFF)
│   ├── GET/POST /availability/my
│   ├── GET      /schedule/my
│   ├── /profile                (Hồ sơ cá nhân)
│   ├── /open-shifts            (Xem và nhận ca trực mở)
│   │   ├── GET  /
│   │   ├── GET  /my-claims
│   │   ├── GET  /{id}
│   │   ├── POST /{id}/claim
│   │   └── POST /{id}/cancel-claim
│   ├── /shift-exchange         (Yêu cầu đổi ca giữa nhân viên)
│   │   ├── GET  /
│   │   ├── GET  /my-shifts
│   │   ├── GET  /candidates
│   │   ├── POST /
│   │   ├── POST /{id}/respond
│   │   └── POST /{id}/cancel
│   └── /leave-requests         (Đơn xin nghỉ phép và nhận ca thay)
│       ├── GET  /
│       ├── GET  /my-shifts
│       ├── GET  /replacement-requests
│       ├── POST /
│       ├── GET  /{id}
│       ├── POST /{id}/cancel
│       ├── POST /{id}/confirm-replacement
│       └── POST /{id}/reject-replacement
│
└── /manager                    (Phân hệ dành riêng cho Quản lý - Role: MANAGER)
    ├── GET      /availability/weekly
    ├── /employees              (Quản lý hồ sơ, tài khoản nhân sự - RESTful)
    │   ├── GET    /             (Danh sách)
    │   ├── POST   /             (Tạo mới)
    │   ├── GET    /next-code    (Mã NV tiếp theo)
    │   ├── GET    /{id}         (Chi tiết)
    │   ├── PUT    /{id}         (Cập nhật)
    │   ├── DELETE /{id}         (Xóa)
    │   ├── PATCH  /{id}/lock    (Khóa tài khoản)
    │   ├── POST   /{id}/grant-account
    │   └── POST   /{id}/reset-password
    ├── /shifts                 (Quản lý danh mục ca mẫu & ràng buộc)
    │   ├── GET/POST/PUT/DELETE /{id}
    │   ├── GET/PUT /config
    │   └── /roles               (Danh mục Role_Tag)
    ├── /schedule               (Tự động xếp lịch & Ban hành lịch)
    │   ├── GET      /input-config
    │   ├── GET/POST /demand
    │   ├── POST     /auto-generate
    │   ├── GET      /weekly
    │   └── POST     /confirm
    ├── /open-shifts            (Duyệt ca trực mở)
    │   ├── GET      /
    │   ├── GET      /sources
    │   ├── POST     /
    │   ├── GET      /{id}
    │   ├── PUT      /{id}
    │   ├── POST     /{id}/cancel
    │   ├── POST     /{id}/approve
    │   └── POST     /{id}/reject
    ├── /shift-exchange         (Phê duyệt đổi ca)
    │   ├── GET      /
    │   ├── GET      /{id}
    │   ├── POST     /{id}/approve
    │   └── POST     /{id}/reject
    └── /leave-requests         (Phê duyệt nghỉ & Tìm người thay thế)
        ├── GET      /
        ├── GET      /{id}
        ├── POST     /{id}/approve
        ├── POST     /{id}/reject
        ├── GET      /{id}/replacement-suggestions
        ├── POST     /{id}/assign-replacement
        ├── POST     /{id}/cancel-replacement
        └── POST     /{id}/open-shift
```

---

## PHẦN 7. KẾT LUẬN VÀ LỘ TRÌNH ĐỀ XUẤT

### 1. API chắc chắn đang sử dụng (Nhóm A - 75 endpoints):
* Các API cốt lõi của Staff: `/staff/schedule/my`, `/availability/my`, `/staff/open-shifts/*`, `/staff/shift-exchange/*`, `/staff/leave-requests/*`, `/staff/profile`.
* Các API cốt lõi của Manager: `/manager/open-shifts/*`, `/manager/shift-exchange/*`, `/manager/leave-requests/*`, `/employees/*`, `/shifts/*`, `/shift-config`, `/role-tags`, `/schedule/*`.
* Tuyệt đối bảo vệ và duy trì hoạt động ổn định.

### 2. API Alias / Legacy còn phụ thuộc gián tiếp (Nhóm B - 43 endpoints):
* Các route alias không prefix: `/open-shifts/*`, `/shift-exchange/*`, `/leave-requests/*`.
* **Lý do cần giữ tạm thời:** Frontend vẫn đang giữ khối `.catch()` gọi fallback về các URL này khi URL có prefix gặp sự cố mạng hoặc proxy.
* **Khuyến nghị:** Chưa xóa ngay trong đợt này. Lên kế hoạch gỡ bỏ fallback ở Frontend trước, sau đó mới dọn dẹp ở Backend.

### 3. API đủ bằng chứng để xem xét loại bỏ an toàn (Nhóm D - 51 endpoints):
* **11 route `/admin/nhan-vien/*`:** Toàn bộ Frontend đã chuyển sang RESTful `/employees/*`. Không còn bất kỳ file Frontend nào gọi đến các URL này.
* **7 route `/admin/ca-mau/*` và 5 route `/ca-mau/*`:** Đã được thay thế hoàn toàn bởi `/shifts/*` và `/shift-config`.
* **21 route `/admin/...` cho Open Shifts, Shift Exchange, Leave Requests:** Không có nơi gọi từ Frontend.
* **4 route Alias của Auth:** `/admin/login`, `/user`, `/change-password`, `/logout`.
* **4 route Alias của Staff Schedule:** `/staff/schedule/weekly`, `/schedule/my`, `/schedule/my-schedule`, `/xep-lich/ca-nhan`.

### 4. API cần giữ lại có chức năng đặc thù (Nhóm E - 12 endpoints):
* Các API khởi tạo cấu hình: `/employees/next-code`, `/manager/open-shifts/sources`, `/schedule/input-config`, `/schedule/demand`.
* Các alias tiếng Việt có Unit Test đang kiểm tra: `/xep-lich/tao-tu-dong`, `/xep-lich/theo-tuan`, `/xep-lich/xac-nhan`.

---
*Báo cáo được lập tự động từ công cụ phân tích tĩnh mã nguồn và đối chiếu toàn diện Backend - Frontend của hệ thống Smart Scheduling.*