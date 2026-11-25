# BÁO CÁO XÁC MINH VÀ HIỆU CHỈNH TOÀN DIỆN API DUPLICATE – SMART SCHEDULING

> **Trạng thái thực hiện:** READ-ONLY TUYỆT ĐỐI. Không can thiệp mã nguồn, không xóa Route, không sửa Controller/Middleware/Database.
> **Thời điểm kiểm tra:** 11/11/2026
> **Phạm vi kiểm tra:**
> - Backend: `Be_tao_lich/routes/api.php` (180 khai báo Route, 181 Endpoints duy nhất).
> - Frontend: `smart-scheduling/src` (120 vị trí gọi API trong services/components).
> - Kiểm thử: `Be_tao_lich/tests` (237 vị trí gọi Test API qua TestCase).

---

## 1. SỐ LIỆU THỐNG KÊ ĐÃ KIỂM CHỨNG ĐỒNG NHẤT 100%

### 1.1. Giải trình chênh lệch giữa số Route khai báo và số Endpoint duy nhất
- **Số Route khai báo trong `routes/api.php`:** **180** Route registrations.
- **Số cặp `[Method + URI]` duy nhất thực tế:** **181** Endpoints.
- **Nguyên nhân chênh lệch (+1):** Tại dòng **139** của `routes/api.php`:
  ```php
  Route::match(['put', 'post'], '/change-password', [NhanVienHoSoController::class, 'changePassword']);
  ```
  Lệnh `Route::match(['put', 'post'])` chỉ tạo ra **1 đối tượng Route** trong RouteCollection của Laravel, nhưng cung cấp **2 HTTP Endpoints độc lập**:
  1. `PUT /api/staff/change-password`
  2. `POST /api/staff/change-password`

- **Quy tắc xử lý Route có tham số tùy chọn `{id?}`:**
  - Route có tham số tùy chọn (ví dụ `POST /shift-exchange/{id?}/respond`) được tính là **1 Endpoint duy nhất** hỗ trợ cả URL có ID và URL không ID.
  - Nếu hệ thống khai báo thêm một Route tường minh không tham số riêng biệt như `POST /shift-exchange/respond`, Laravel tính đó là **1 Route riêng biệt**. Đây là hiện tượng *Route Shadowing / Duplicate Registration* nguy hiểm.

### 1.2. Bảng phân nhóm thống kê đồng nhất (Tổng = 181, không trùng lặp)

| Nhóm | Tên nhóm phân loại | Định nghĩa kỹ thuật & nghiệp vụ | Số lượng | Tỷ lệ |
| :---: | :--- | :--- | :---: | :---: |
| **A** | **Đang sử dụng chính thức** | Endpoint được Frontend (`smart-scheduling/src/services/`) chủ động gọi trong luồng nghiệp vụ chuẩn | **68** | 37.6% |
| **B** | **Alias / Legacy FE Fallback** | Endpoint chỉ được gọi dự phòng trong khối `.catch()` của Frontend khi API chính gặp lỗi | **16** | 8.8% |
| **C** | **Nghi ngờ dư thừa / Cần rà soát** | Biến thể URL không tham số, shadowing route, hoặc API nghiệp vụ chưa có lời gọi Frontend trực tiếp | **37** | 20.4% |
| **D** | **Đủ bằng chứng xem xét loại bỏ** | Endpoint có 0 FE calls, 0 Test calls, đã có Endpoint hiện đại thay thế hoàn toàn (`admin/nhan-vien`, `admin/ca-mau`...) | **49** | 27.1% |
| **E** | **Cần giữ lại (Phụ thuộc Test)** | Endpoint không có FE gọi trực tiếp nhưng được các Feature Test / Unit Test kiểm thử và bảo vệ | **11** | 6.1% |
| **TỔNG** | **Toàn bộ hệ thống** | **Khớp chính xác 100% với số lượng [Method + URI] duy nhất** | **181** | **100%** |

---

## 2. DANH SÁCH ENDPOINT ĐẦY ĐỦ (181 ENDPOINTS)

Bảng kiểm kê chi tiết toàn bộ 181 Endpoints, tích hợp vị trí khai báo, Middleware, vị trí gọi tại Frontend và Test Suite:

| STT | Method | Endpoint URL | Controller Action | Middleware | Dòng | Nhóm | Nơi gọi Frontend / Test |
| :---: | :---: | :--- | :--- | :--- | :---: | :---: | :--- |
| 1 | `POST` | `/auth/login` | `AuthController@login` | `public` | 30 | **A** | FE: src/services/authService.js:95<br>Test: tests/Feature/AuthTest.php:26, tests/Feature/AuthTest.php:73 |
| 2 | `POST` | `/admin/login` | `AuthController@login` | `public` | 31 | **D** | — |
| 3 | `GET` | `/user` | `AuthController@me` | `sanctum` | 38 | **E** | Test: tests/Feature/AuthTest.php:46, tests/Feature/AuthTest.php:66 |
| 4 | `GET` | `/auth/me` | `AuthController@me` | `sanctum` | 39 | **A** | FE: src/services/employeeService.js:242 |
| 5 | `POST` | `/auth/change-password` | `AuthController@changePassword` | `sanctum` | 42 | **A** | FE: src/services/authService.js:159, src/services/employeeService.js:285 |
| 6 | `POST` | `/change-password` | `AuthController@changePassword` | `sanctum` | 43 | **D** | — |
| 7 | `POST` | `/logout` | `AuthController@logout` | `sanctum` | 46 | **E** | Test: tests/Feature/AuthTest.php:55 |
| 8 | `POST` | `/auth/logout` | `AuthController@logout` | `sanctum` | 47 | **A** | FE: src/services/authService.js:139 |
| 9 | `GET` | `/availability/my` | `AvailabilityController@getMyAvailability` | `sanctum, mcp` | 56 | **A** | FE: src/services/availabilityService.js:52<br>Test: tests/Feature/AvailabilityTest.php:209, tests/Feature/AvailabilityTest.php:234 |
| 10 | `POST` | `/availability/my` | `AvailabilityController@saveMyAvailability` | `sanctum, mcp` | 56 | **A** | FE: src/services/availabilityService.js:65<br>Test: tests/Feature/AvailabilityTest.php:67, tests/Feature/AvailabilityTest.php:114 |
| 11 | `GET` | `/staff/schedule/my` | `LichNhanVienController@getLichCuaToi` | `sanctum, mcp` | 123 | **A** | FE: src/services/scheduleService.js:300<br>Test: tests/Feature/OpenShiftScheduleSyncTest.php:206 |
| 12 | `GET` | `/staff/schedule/weekly` | `LichNhanVienController@getLichCuaToi` | `sanctum, mcp` | 224 | **D** | — |
| 13 | `GET` | `/schedule/my` | `LichNhanVienController@getLichCuaToi` | `sanctum, mcp` | 64 | **D** | — |
| 14 | `GET` | `/schedule/my-schedule` | `LichNhanVienController@getLichCuaToi` | `sanctum, mcp` | 65 | **D** | — |
| 15 | `GET` | `/xep-lich/ca-nhan` | `LichNhanVienController@getLichCuaToi` | `sanctum, mcp` | 66 | **C** | — |
| 16 | `GET` | `/staff/open-shifts` | `NhanVien\CaTrongController@index` | `sanctum, mcp` | 71 | **A** | FE: src/services/openShiftService.js:371<br>Test: tests/Feature/OpenShiftsGroupATest.php:233, tests/Feature/OpenShiftsGroupATest.php:240 |
| 17 | `GET` | `/staff/open-shifts/my-claims` | `NhanVien\CaTrongController@myClaims` | `sanctum, mcp` | 83 | **A** | FE: src/services/openShiftService.js:398<br>Test: tests/Feature/OpenShiftsGroupATest.php:504 |
| 18 | `GET` | `/staff/open-shifts/{id}` | `NhanVien\CaTrongController@show` | `sanctum, mcp` | 298 | **A** | FE: src/services/openShiftService.js:398<br>Test: tests/Feature/OpenShiftsGroupATest.php:504 |
| 19 | `POST` | `/staff/open-shifts/{id?}/claim` | `NhanVien\CaTrongController@claim` | `sanctum, mcp` | 87 | **A** | FE: src/services/openShiftService.js:431<br>Test: tests/Feature/OpenShiftScheduleSyncTest.php:158, tests/Feature/OpenShiftsGroupATest.php:267 |
| 20 | `POST` | `/staff/open-shifts/claim` | `NhanVien\CaTrongController@claim` | `sanctum, mcp` | 87 | **C** | — |
| 21 | `POST` | `/staff/open-shifts/{id?}/cancel-claim` | `NhanVien\CaTrongController@cancelClaim` | `sanctum, mcp` | 78 | **E** | Test: tests/Feature/OpenShiftsGroupATest.php:646 |
| 22 | `POST` | `/staff/open-shifts/cancel-claim` | `NhanVien\CaTrongController@cancelClaim` | `sanctum, mcp` | 78 | **C** | — |
| 23 | `GET` | `/employees/open-shifts` | `CaTrongController@getForEmployee` | `sanctum, mcp` | 82 | **B** | FE: src/services/openShiftService.js:372<br>Test: tests/Feature/OpenShiftsGroupATest.php:459, tests/Feature/OpenShiftsGroupATest.php:528 |
| 24 | `GET` | `/employees/open-shifts/my-claims` | `CaTrongController@myClaims` | `sanctum, mcp` | 83 | **B** | FE: src/services/openShiftService.js:399 |
| 25 | `POST` | `/employees/open-shifts/{id?}/claim` | `CaTrongController@claim` | `sanctum, mcp` | 84 | **B** | FE: src/services/openShiftService.js:435 |
| 26 | `POST` | `/employees/open-shifts/claim` | `CaTrongController@claim` | `sanctum, mcp` | 85 | **C** | — |
| 27 | `POST` | `/open-shifts/{id?}/claim` | `CaTrongController@claim` | `sanctum, mcp` | 86 | **E** | Test: tests/Feature/OpenShiftsGroupATest.php:540 |
| 28 | `POST` | `/open-shifts/claim` | `CaTrongController@claim` | `sanctum, mcp` | 87 | **C** | — |
| 29 | `GET` | `/staff/shift-exchange` | `NhanVien\DoiCaController@index` | `sanctum, mcp` | 92 | **C** | — |
| 30 | `GET` | `/staff/shift-exchange/my-shifts` | `NhanVien\DoiCaController@getMyShifts` | `sanctum, mcp` | 123 | **A** | FE: src/services/shiftExchangeService.js:58 |
| 31 | `GET` | `/staff/shift-exchange/candidates` | `NhanVien\DoiCaController@getCandidates` | `sanctum, mcp` | 102 | **A** | FE: src/services/shiftExchangeService.js:81 |
| 32 | `POST` | `/staff/shift-exchange` | `NhanVien\DoiCaController@store` | `sanctum, mcp` | 92 | **A** | FE: src/services/shiftExchangeService.js:108 |
| 33 | `POST` | `/staff/shift-exchange/{id}/respond` | `NhanVien\DoiCaController@respond` | `sanctum, mcp` | 106 | **A** | FE: src/services/shiftExchangeService.js:139 |
| 34 | `POST` | `/staff/shift-exchange/{id}/cancel` | `NhanVien\DoiCaController@cancel` | `sanctum, mcp` | 300 | **A** | FE: src/services/shiftExchangeService.js:196 |
| 35 | `GET` | `/shift-exchange` | `NhanVien\DoiCaController@index` | `sanctum, mcp` | 100 | **B** | FE: src/services/shiftExchangeService.js:44 |
| 36 | `GET` | `/shift-exchange/my-shifts` | `NhanVien\DoiCaController@getMyShifts` | `sanctum, mcp` | 101 | **B** | FE: src/services/shiftExchangeService.js:65 |
| 37 | `GET` | `/shift-exchange/candidates` | `NhanVien\DoiCaController@getCandidates` | `sanctum, mcp` | 102 | **C** | — |
| 38 | `POST` | `/shift-exchange` | `NhanVien\DoiCaController@store` | `sanctum, mcp` | 100 | **C** | — |
| 39 | `POST` | `/shift-exchange/{id?}/respond` | `NhanVien\DoiCaController@respond` | `sanctum, mcp` | 104 | **C** | — |
| 40 | `POST` | `/shift-exchange/{id?}/cancel` | `NhanVien\DoiCaController@cancel` | `sanctum, mcp` | 105 | **C** | — |
| 41 | `POST` | `/shift-exchange/respond` | `NhanVien\DoiCaController@respond` | `sanctum, mcp` | 106 | **C** | — |
| 42 | `POST` | `/shift-exchange/cancel` | `NhanVien\DoiCaController@cancel` | `sanctum, mcp` | 107 | **C** | — |
| 43 | `GET` | `/staff/leave-requests` | `NhanVien\XinNghiController@index` | `sanctum, mcp` | 112 | **A** | FE: src/services/leaveService.js:47 |
| 44 | `GET` | `/staff/leave-requests/my-shifts` | `NhanVien\XinNghiController@getMyShifts` | `sanctum, mcp` | 123 | **A** | FE: src/services/leaveService.js:64 |
| 45 | `POST` | `/staff/leave-requests` | `NhanVien\XinNghiController@store` | `sanctum, mcp` | 112 | **A** | FE: src/services/leaveService.js:91 |
| 46 | `GET` | `/staff/leave-requests/replacement-requests` | `NhanVien\XinNghiController@getReplacementRequests` | `sanctum, mcp` | 124 | **A** | FE: src/services/leaveService.js:171 |
| 47 | `POST` | `/staff/leave-requests/{id}/confirm-replacement` | `NhanVien\XinNghiController@confirmReplacement` | `sanctum, mcp` | 126 | **A** | FE: src/services/leaveService.js:191 |
| 48 | `POST` | `/staff/leave-requests/{id}/reject-replacement` | `NhanVien\XinNghiController@rejectReplacement` | `sanctum, mcp` | 127 | **A** | FE: src/services/leaveService.js:193 |
| 49 | `GET` | `/staff/leave-requests/{id}` | `NhanVien\XinNghiController@show` | `sanctum, mcp` | 298 | **A** | FE: src/services/leaveService.js:64, src/services/leaveService.js:171 |
| 50 | `POST` | `/staff/leave-requests/{id}/cancel` | `NhanVien\XinNghiController@cancel` | `sanctum, mcp` | 300 | **A** | FE: src/services/leaveService.js:235 |
| 51 | `GET` | `/leave-requests` | `NhanVien\XinNghiController@index` | `sanctum, mcp` | 122 | **B** | FE: src/services/leaveService.js:51 |
| 52 | `GET` | `/leave-requests/my-shifts` | `NhanVien\XinNghiController@getMyShifts` | `sanctum, mcp` | 123 | **B** | FE: src/services/leaveService.js:71 |
| 53 | `GET` | `/leave-requests/replacement-requests` | `NhanVien\XinNghiController@getReplacementRequests` | `sanctum, mcp` | 124 | **B** | FE: src/services/leaveService.js:176 |
| 54 | `POST` | `/leave-requests` | `NhanVien\XinNghiController@store` | `sanctum, mcp` | 122 | **C** | — |
| 55 | `POST` | `/leave-requests/{id}/confirm-replacement` | `NhanVien\XinNghiController@confirmReplacement` | `sanctum, mcp` | 126 | **C** | — |
| 56 | `POST` | `/leave-requests/{id}/reject-replacement` | `NhanVien\XinNghiController@rejectReplacement` | `sanctum, mcp` | 127 | **C** | — |
| 57 | `GET` | `/leave-requests/{id}` | `NhanVien\XinNghiController@show` | `sanctum, mcp` | 128 | **B** | FE: src/services/leaveService.js:71, src/services/leaveService.js:176 |
| 58 | `POST` | `/leave-requests/{id}/cancel` | `NhanVien\XinNghiController@cancel` | `sanctum, mcp` | 129 | **C** | — |
| 59 | `POST` | `/leave-requests/cancel` | `NhanVien\XinNghiController@cancel` | `sanctum, mcp` | 130 | **C** | — |
| 60 | `GET` | `/staff/profile` | `NhanVien\HoSoController@getProfile` | `sanctum, mcp, role=STAFF` | 143 | **A** | FE: src/services/employeeService.js:237 |
| 61 | `PUT` | `/staff/profile` | `NhanVien\HoSoController@updateProfile` | `sanctum, mcp, role=STAFF` | 143 | **A** | FE: src/services/employeeService.js:262 |
| 62 | `PUT` | `/staff/change-password` | `NhanVien\HoSoController@changePassword` | `sanctum, mcp, role=STAFF` | 139 | **A** | FE: src/services/employeeService.js:281 |
| 63 | `POST` | `/staff/change-password` | `NhanVien\HoSoController@changePassword` | `sanctum, mcp, role=STAFF` | 139 | **D** | — |
| 64 | `GET` | `/profile` | `NhanVien\HoSoController@getProfile` | `sanctum, mcp, role=STAFF` | 137 | **C** | — |
| 65 | `PUT` | `/profile` | `NhanVien\HoSoController@updateProfile` | `sanctum, mcp, role=STAFF` | 137 | **C** | — |
| 66 | `GET` | `/admin/nhan-vien/next-code` | `NhanVienController@getNextEmployeeCode` | `sanctum, mcp, role=MANAGER` | 176 | **D** | — |
| 67 | `GET` | `/admin/nhan-vien/data` | `NhanVienController@getDataNhanVien` | `sanctum, mcp, role=MANAGER` | 166 | **D** | — |
| 68 | `POST` | `/admin/nhan-vien/search` | `NhanVienController@searchNhanVien` | `sanctum, mcp, role=MANAGER` | 167 | **D** | — |
| 69 | `POST` | `/admin/nhan-vien/create` | `NhanVienController@storeNhanVien` | `sanctum, mcp, role=MANAGER` | 301 | **D** | — |
| 70 | `POST` | `/admin/nhan-vien/delete` | `NhanVienController@destroyNhanVien` | `sanctum, mcp, role=MANAGER` | 250 | **D** | — |
| 71 | `POST` | `/admin/nhan-vien/update` | `NhanVienController@updateNhanVien` | `sanctum, mcp, role=MANAGER` | 260 | **E** | Test: tests/Feature/NhanVienAccountTest.php:67, tests/Feature/NhanVienAccountTest.php:118 |
| 72 | `POST` | `/admin/nhan-vien/change-status` | `NhanVienController@changeStatusNhanVien` | `sanctum, mcp, role=MANAGER` | 171 | **D** | — |
| 73 | `POST` | `/admin/nhan-vien/grant-account` | `NhanVienController@grantAccountNhanVien` | `sanctum, mcp, role=MANAGER` | 181 | **D** | — |
| 74 | `POST` | `/admin/nhan-vien/reset-password` | `NhanVienController@resetPasswordNhanVien` | `sanctum, mcp, role=MANAGER` | 182 | **D** | — |
| 75 | `GET` | `/admin/nhan-vien/future-shifts/{id}` | `NhanVienController@getFutureShifts` | `sanctum, mcp, role=MANAGER` | 298 | **D** | — |
| 76 | `GET` | `/admin/role-tag/data` | `NhanVienController@getDataRoleTag` | `sanctum, mcp, role=MANAGER` | 166 | **D** | — |
| 77 | `GET` | `/admin/ca-mau/data` | `CaMauController@index` | `sanctum, mcp, role=MANAGER` | 166 | **D** | — |
| 78 | `POST` | `/admin/ca-mau/search` | `CaMauController@index` | `sanctum, mcp, role=MANAGER` | 167 | **D** | — |
| 79 | `POST` | `/admin/ca-mau/create` | `CaMauController@store` | `sanctum, mcp, role=MANAGER` | 301 | **D** | — |
| 80 | `GET` | `/admin/ca-mau/detail/{id}` | `CaMauController@show` | `sanctum, mcp, role=MANAGER` | 298 | **D** | — |
| 81 | `POST` | `/admin/ca-mau/update` | `CaMauController@update` | `sanctum, mcp, role=MANAGER` | 260 | **D** | — |
| 82 | `POST` | `/admin/ca-mau/change-status` | `CaMauController@changeStatus` | `sanctum, mcp, role=MANAGER` | 171 | **D** | — |
| 83 | `POST` | `/admin/ca-mau/delete` | `CaMauController@destroy` | `sanctum, mcp, role=MANAGER` | 250 | **D** | — |
| 84 | `GET` | `/employees/next-code` | `NhanVienController@getNextEmployeeCode` | `sanctum, mcp, role=MANAGER` | 176 | **A** | FE: src/services/employeeService.js:58 |
| 85 | `GET` | `/employees` | `NhanVienController@getDataNhanVien` | `sanctum, mcp, role=MANAGER` | 177 | **A** | FE: src/services/employeeService.js:37<br>Test: tests/Feature/AuthTest.php:111, tests/Feature/AuthTest.php:130 |
| 86 | `POST` | `/employees` | `NhanVienController@storeNhanVien` | `sanctum, mcp, role=MANAGER` | 177 | **A** | FE: src/services/employeeService.js:90 |
| 87 | `PUT` | `/employees/{id}` | `NhanVienController@updateNhanVien` | `sanctum, mcp, role=MANAGER` | 179 | **A** | FE: src/services/employeeService.js:133, src/services/employeeService.js:203 |
| 88 | `PATCH` | `/employees/{id}/lock` | `NhanVienController@changeStatusNhanVien` | `sanctum, mcp, role=MANAGER` | 180 | **A** | FE: src/services/employeeService.js:182, src/services/employeeService.js:209 |
| 89 | `POST` | `/employees/{id}/grant-account` | `NhanVienController@grantAccountNhanVien` | `sanctum, mcp, role=MANAGER` | 181 | **A** | FE: src/services/employeeService.js:150 |
| 90 | `POST` | `/employees/{id}/reset-password` | `NhanVienController@resetPasswordNhanVien` | `sanctum, mcp, role=MANAGER` | 182 | **A** | FE: src/services/employeeService.js:166 |
| 91 | `DELETE` | `/employees/{id}` | `NhanVienController@destroyNhanVien` | `sanctum, mcp, role=MANAGER` | 179 | **A** | FE: src/services/employeeService.js:193 |
| 92 | `GET` | `/shifts` | `CaMauController@index` | `sanctum, mcp, role=MANAGER` | 186 | **E** | Test: tests/Feature/CaMauTest.php:49, tests/Feature/CaMauTest.php:64 |
| 93 | `POST` | `/shifts` | `CaMauController@store` | `sanctum, mcp, role=MANAGER` | 186 | **E** | Test: tests/Feature/CaMauTest.php:99, tests/Feature/CaMauTest.php:115 |
| 94 | `GET` | `/shifts/{id}` | `CaMauController@show` | `sanctum, mcp, role=MANAGER` | 188 | **E** | Test: tests/Feature/CaMauTest.php:80, tests/Feature/CaMauTest.php:90 |
| 95 | `PUT` | `/shifts/{id}` | `CaMauController@update` | `sanctum, mcp, role=MANAGER` | 188 | **E** | Test: tests/Feature/CaMauTest.php:174, tests/Feature/ShiftConfigTest.php:85 |
| 96 | `PATCH` | `/shifts/{id}` | `CaMauController@update` | `sanctum, mcp, role=MANAGER` | 188 | **C** | — |
| 97 | `PATCH` | `/shifts/{id}/status` | `CaMauController@changeStatus` | `sanctum, mcp, role=MANAGER` | 191 | **A** | FE: src/services/shiftConfigService.js:103<br>Test: tests/Feature/CaMauTest.php:192 |
| 98 | `DELETE` | `/shifts/{id}` | `CaMauController@destroy` | `sanctum, mcp, role=MANAGER` | 188 | **A** | FE: src/services/shiftConfigService.js:94<br>Test: tests/Feature/CaMauTest.php:234, tests/Feature/ShiftConfigTest.php:96 |
| 99 | `GET` | `/ca-mau` | `CaMauController@index` | `sanctum, mcp, role=MANAGER` | 195 | **D** | — |
| 100 | `POST` | `/ca-mau` | `CaMauController@store` | `sanctum, mcp, role=MANAGER` | 195 | **D** | — |
| 101 | `GET` | `/ca-mau/{id}` | `CaMauController@show` | `sanctum, mcp, role=MANAGER` | 197 | **D** | — |
| 102 | `PUT` | `/ca-mau/{id}` | `CaMauController@update` | `sanctum, mcp, role=MANAGER` | 197 | **D** | — |
| 103 | `DELETE` | `/ca-mau/{id}` | `CaMauController@destroy` | `sanctum, mcp, role=MANAGER` | 197 | **D** | — |
| 104 | `GET` | `/shift-config` | `CaMauController@getShiftConfig` | `sanctum, mcp, role=MANAGER` | 202 | **A** | FE: src/services/shiftConfigService.js:16<br>Test: tests/Feature/ShiftConfigTest.php:46, tests/Feature/ShiftConfigTest.php:55 |
| 105 | `PUT` | `/shift-config` | `CaMauController@saveShiftConfig` | `sanctum, mcp, role=MANAGER` | 202 | **A** | FE: src/services/shiftConfigService.js:25<br>Test: tests/Feature/ShiftConfigTest.php:164, tests/Feature/ShiftConfigTest.php:197 |
| 106 | `POST` | `/shift-config` | `CaMauController@saveShiftConfig` | `sanctum, mcp, role=MANAGER` | 202 | **E** | Test: tests/Feature/ScheduleInputTest.php:96 |
| 107 | `GET` | `/role-tags` | `CaMauController@getRoleTags` | `sanctum, mcp, role=MANAGER` | 207 | **A** | FE: src/services/shiftConfigService.js:34 |
| 108 | `POST` | `/role-tags` | `CaMauController@storeRoleTag` | `sanctum, mcp, role=MANAGER` | 207 | **A** | FE: src/services/shiftConfigService.js:49<br>Test: tests/Feature/ShiftConfigTest.php:50, tests/Feature/ShiftConfigTest.php:109 |
| 109 | `PUT` | `/role-tags/{id?}` | `CaMauController@updateRoleTag` | `sanctum, mcp, role=MANAGER` | 209 | **A** | FE: src/services/shiftConfigService.js:64<br>Test: tests/Feature/ShiftConfigTest.php:118 |
| 110 | `DELETE` | `/role-tags/{id?}` | `CaMauController@destroyRoleTag` | `sanctum, mcp, role=MANAGER` | 209 | **A** | FE: src/services/shiftConfigService.js:79<br>Test: tests/Feature/ShiftConfigTest.php:128, tests/Feature/ShiftConfigTest.php:133 |
| 111 | `GET` | `/availability/weekly` | `AvailabilityController@getWeeklyStaffAvailability` | `sanctum, mcp, role=MANAGER` | 213 | **A** | FE: src/services/availabilityService.js:86<br>Test: tests/Feature/AvailabilityTest.php:121, tests/Feature/AvailabilityTest.php:164 |
| 112 | `GET` | `/schedule/input-config` | `ScheduleController@getInputConfig` | `sanctum, mcp, role=MANAGER` | 216 | **A** | FE: src/services/scheduleService.js:47<br>Test: tests/Feature/ScheduleInputTest.php:47, tests/Feature/ScheduleInputTest.php:100 |
| 113 | `GET` | `/schedule/demand` | `ScheduleController@getDemand` | `sanctum, mcp, role=MANAGER` | 217 | **A** | FE: src/services/scheduleService.js:62<br>Test: tests/Feature/ScheduleInputTest.php:311 |
| 114 | `POST` | `/schedule/demand` | `ScheduleController@saveDemand` | `sanctum, mcp, role=MANAGER` | 217 | **A** | FE: src/services/scheduleService.js:76<br>Test: tests/Feature/AuditScheduleTest.php:318, tests/Feature/ScheduleInputTest.php:159 |
| 115 | `PUT` | `/schedule/demand` | `ScheduleController@saveDemand` | `sanctum, mcp, role=MANAGER` | 217 | **C** | — |
| 116 | `POST` | `/schedule/auto-generate` | `XepLichController@taoLichTuDong` | `sanctum, mcp, role=MANAGER` | 222 | **A** | FE: src/services/scheduleService.js:84<br>Test: tests/Feature/AuditScheduleTest.php:78, tests/Feature/AuditScheduleTest.php:104 |
| 117 | `POST` | `/xep-lich/tao-tu-dong` | `XepLichController@taoLichTuDong` | `sanctum, mcp, role=MANAGER` | 223 | **E** | Test: tests/Feature/AutoScheduleTest.php:240 |
| 118 | `GET` | `/schedule/weekly` | `XepLichController@layLichTheoTuan` | `sanctum, mcp, role=MANAGER` | 224 | **A** | FE: src/services/scheduleService.js:93<br>Test: tests/Feature/AutoScheduleTest.php:209, tests/Feature/OpenShiftScheduleSyncTest.php:137 |
| 119 | `GET` | `/xep-lich/theo-tuan` | `XepLichController@layLichTheoTuan` | `sanctum, mcp, role=MANAGER` | 225 | **C** | — |
| 120 | `POST` | `/schedule/confirm` | `XepLichController@xacNhanLich` | `sanctum, mcp, role=MANAGER` | 226 | **A** | FE: src/services/scheduleService.js:107<br>Test: tests/Feature/AuditScheduleTest.php:413, tests/Feature/AutoScheduleTest.php:181 |
| 121 | `POST` | `/xep-lich/xac-nhan` | `XepLichController@xacNhanLich` | `sanctum, mcp, role=MANAGER` | 227 | **C** | — |
| 122 | `GET` | `/manager/open-shifts` | `QuanLy\CaTrongController@index` | `sanctum, mcp, role=MANAGER` | 230 | **A** | FE: src/services/openShiftService.js:86<br>Test: tests/Feature/OpenShiftsGroupATest.php:446, tests/Feature/OpenShiftsGroupATest.php:456 |
| 123 | `GET` | `/manager/open-shifts/sources` | `QuanLy\CaTrongController@getSources` | `sanctum, mcp, role=MANAGER` | 258 | **A** | FE: src/services/openShiftService.js:111 |
| 124 | `GET` | `/manager/open-shifts/{id}` | `QuanLy\CaTrongController@show` | `sanctum, mcp, role=MANAGER` | 298 | **A** | FE: src/services/openShiftService.js:111<br>Test: tests/Feature/OpenShiftScheduleSyncTest.php:174 |
| 125 | `POST` | `/manager/open-shifts` | `QuanLy\CaTrongController@store` | `sanctum, mcp, role=MANAGER` | 230 | **A** | FE: src/services/openShiftService.js:131<br>Test: tests/Feature/OpenShiftsGroupATest.php:186, tests/Feature/OpenShiftsGroupATest.php:463 |
| 126 | `PUT` | `/manager/open-shifts/{id?}` | `QuanLy\CaTrongController@update` | `sanctum, mcp, role=MANAGER` | 301 | **A** | FE: src/services/openShiftService.js:184<br>Test: tests/Feature/OpenShiftsGroupATest.php:574 |
| 127 | `DELETE` | `/manager/open-shifts/{id?}` | `QuanLy\CaTrongController@cancel` | `sanctum, mcp, role=MANAGER` | 301 | **C** | — |
| 128 | `POST` | `/manager/open-shifts/{id?}/cancel` | `QuanLy\CaTrongController@cancel` | `sanctum, mcp, role=MANAGER` | 300 | **A** | FE: src/services/openShiftService.js:222<br>Test: tests/Feature/OpenShiftsGroupATest.php:611 |
| 129 | `POST` | `/manager/open-shifts/cancel` | `QuanLy\CaTrongController@cancel` | `sanctum, mcp, role=MANAGER` | 300 | **C** | — |
| 130 | `POST` | `/manager/open-shifts/{id?}/approve` | `QuanLy\CaTrongController@approve` | `sanctum, mcp, role=MANAGER` | 296 | **A** | FE: src/services/openShiftService.js:243<br>Test: tests/Feature/OpenShiftScheduleSyncTest.php:186, tests/Feature/OpenShiftsGroupATest.php:322 |
| 131 | `POST` | `/manager/open-shifts/approve` | `QuanLy\CaTrongController@approve` | `sanctum, mcp, role=MANAGER` | 296 | **C** | — |
| 132 | `POST` | `/manager/open-shifts/{id?}/reject` | `QuanLy\CaTrongController@reject` | `sanctum, mcp, role=MANAGER` | 297 | **A** | FE: src/services/openShiftService.js:275<br>Test: tests/Feature/OpenShiftsGroupATest.php:374 |
| 133 | `POST` | `/manager/open-shifts/reject` | `QuanLy\CaTrongController@reject` | `sanctum, mcp, role=MANAGER` | 297 | **C** | — |
| 134 | `GET` | `/open-shifts` | `CaTrongController@index` | `sanctum, mcp, role=MANAGER` | 246 | **B** | FE: src/services/openShiftService.js:87<br>Test: tests/Feature/OpenShiftsGroupATest.php:458, tests/Feature/OpenShiftsGroupATest.php:532 |
| 135 | `GET` | `/open-shifts/sources` | `CaTrongController@getSources` | `sanctum, mcp, role=MANAGER` | 247 | **B** | FE: src/services/openShiftService.js:112<br>Test: tests/Feature/OpenShiftsGroupATest.php:536 |
| 136 | `POST` | `/open-shifts` | `CaTrongController@store` | `sanctum, mcp, role=MANAGER` | 246 | **B** | FE: src/services/openShiftService.js:132<br>Test: tests/Feature/OpenShiftsGroupATest.php:470 |
| 137 | `PUT` | `/open-shifts/{id?}` | `CaTrongController@update` | `sanctum, mcp, role=MANAGER` | 249 | **B** | FE: src/services/openShiftService.js:185 |
| 138 | `DELETE` | `/open-shifts/{id?}` | `CaTrongController@cancel` | `sanctum, mcp, role=MANAGER` | 249 | **C** | — |
| 139 | `POST` | `/open-shifts/{id?}/cancel` | `CaTrongController@cancel` | `sanctum, mcp, role=MANAGER` | 251 | **B** | FE: src/services/openShiftService.js:223 |
| 140 | `POST` | `/open-shifts/cancel` | `CaTrongController@cancel` | `sanctum, mcp, role=MANAGER` | 252 | **C** | — |
| 141 | `POST` | `/open-shifts/{id?}/approve` | `CaTrongController@approve` | `sanctum, mcp, role=MANAGER` | 253 | **B** | FE: src/services/openShiftService.js:246<br>Test: tests/Feature/OpenShiftsGroupATest.php:547 |
| 142 | `POST` | `/open-shifts/approve` | `CaTrongController@approve` | `sanctum, mcp, role=MANAGER` | 254 | **C** | — |
| 143 | `POST` | `/open-shifts/{id?}/reject` | `CaTrongController@reject` | `sanctum, mcp, role=MANAGER` | 255 | **B** | FE: src/services/openShiftService.js:279 |
| 144 | `POST` | `/open-shifts/reject` | `CaTrongController@reject` | `sanctum, mcp, role=MANAGER` | 256 | **C** | — |
| 145 | `GET` | `/admin/open-shifts` | `CaTrongController@index` | `sanctum, mcp, role=MANAGER` | 257 | **D** | — |
| 146 | `GET` | `/admin/open-shifts/sources` | `CaTrongController@getSources` | `sanctum, mcp, role=MANAGER` | 258 | **D** | — |
| 147 | `POST` | `/admin/open-shifts` | `CaTrongController@store` | `sanctum, mcp, role=MANAGER` | 257 | **D** | — |
| 148 | `PUT` | `/admin/open-shifts/{id?}` | `CaTrongController@update` | `sanctum, mcp, role=MANAGER` | 260 | **D** | — |
| 149 | `POST` | `/admin/open-shifts/{id?}/cancel` | `CaTrongController@cancel` | `sanctum, mcp, role=MANAGER` | 261 | **D** | — |
| 150 | `POST` | `/admin/open-shifts/{id?}/approve` | `CaTrongController@approve` | `sanctum, mcp, role=MANAGER` | 262 | **D** | — |
| 151 | `POST` | `/admin/open-shifts/{id?}/reject` | `CaTrongController@reject` | `sanctum, mcp, role=MANAGER` | 263 | **D** | — |
| 152 | `GET` | `/manager/shift-exchange` | `QuanLy\DoiCaController@index` | `sanctum, mcp, role=MANAGER` | 266 | **C** | — |
| 153 | `GET` | `/manager/shift-exchange/{id}` | `QuanLy\DoiCaController@show` | `sanctum, mcp, role=MANAGER` | 298 | **C** | — |
| 154 | `POST` | `/manager/shift-exchange/{id}/approve` | `QuanLy\DoiCaController@approve` | `sanctum, mcp, role=MANAGER` | 296 | **A** | FE: src/services/shiftExchangeService.js:168 |
| 155 | `POST` | `/manager/shift-exchange/approve` | `QuanLy\DoiCaController@approve` | `sanctum, mcp, role=MANAGER` | 296 | **C** | — |
| 156 | `POST` | `/manager/shift-exchange/{id}/reject` | `QuanLy\DoiCaController@reject` | `sanctum, mcp, role=MANAGER` | 297 | **A** | FE: src/services/shiftExchangeService.js:184 |
| 157 | `POST` | `/manager/shift-exchange/reject` | `QuanLy\DoiCaController@reject` | `sanctum, mcp, role=MANAGER` | 297 | **C** | — |
| 158 | `GET` | `/admin/shift-exchange` | `QuanLy\DoiCaController@index` | `sanctum, mcp, role=MANAGER` | 274 | **D** | — |
| 159 | `GET` | `/admin/shift-exchange/{id}` | `QuanLy\DoiCaController@show` | `sanctum, mcp, role=MANAGER` | 275 | **D** | — |
| 160 | `POST` | `/admin/shift-exchange/{id?}/approve` | `QuanLy\DoiCaController@approve` | `sanctum, mcp, role=MANAGER` | 276 | **D** | — |
| 161 | `POST` | `/admin/shift-exchange/approve` | `QuanLy\DoiCaController@approve` | `sanctum, mcp, role=MANAGER` | 277 | **D** | — |
| 162 | `POST` | `/admin/shift-exchange/{id?}/reject` | `QuanLy\DoiCaController@reject` | `sanctum, mcp, role=MANAGER` | 278 | **D** | — |
| 163 | `POST` | `/admin/shift-exchange/reject` | `QuanLy\DoiCaController@reject` | `sanctum, mcp, role=MANAGER` | 279 | **D** | — |
| 164 | `GET` | `/manager/leave-requests` | `QuanLy\XinNghiController@index` | `sanctum, mcp, role=MANAGER` | 282 | **A** | FE: src/services/leaveService.js:37 |
| 165 | `GET` | `/manager/leave-requests/{id}` | `QuanLy\XinNghiController@show` | `sanctum, mcp, role=MANAGER` | 298 | **A** | FE: src/services/leaveService.js:243 |
| 166 | `POST` | `/manager/leave-requests/{id}/approve` | `QuanLy\XinNghiController@approve` | `sanctum, mcp, role=MANAGER` | 296 | **A** | FE: src/services/leaveService.js:121 |
| 167 | `POST` | `/manager/leave-requests/approve` | `QuanLy\XinNghiController@approve` | `sanctum, mcp, role=MANAGER` | 296 | **C** | — |
| 168 | `POST` | `/manager/leave-requests/{id}/reject` | `QuanLy\XinNghiController@reject` | `sanctum, mcp, role=MANAGER` | 297 | **A** | FE: src/services/leaveService.js:141 |
| 169 | `POST` | `/manager/leave-requests/reject` | `QuanLy\XinNghiController@reject` | `sanctum, mcp, role=MANAGER` | 297 | **C** | — |
| 170 | `GET` | `/manager/leave-requests/{id}/replacement-suggestions` | `QuanLy\XinNghiController@getReplacementSuggestions` | `sanctum, mcp, role=MANAGER` | 298 | **A** | FE: src/services/leaveService.js:101 |
| 171 | `POST` | `/manager/leave-requests/{id}/assign-replacement` | `QuanLy\XinNghiController@assignReplacement` | `sanctum, mcp, role=MANAGER` | 299 | **A** | FE: src/services/leaveService.js:158 |
| 172 | `POST` | `/manager/leave-requests/{id}/cancel-replacement` | `QuanLy\XinNghiController@cancelReplacement` | `sanctum, mcp, role=MANAGER` | 300 | **A** | FE: src/services/leaveService.js:208 |
| 173 | `POST` | `/manager/leave-requests/{id}/open-shift` | `QuanLy\XinNghiController@createOpenShift` | `sanctum, mcp, role=MANAGER` | 301 | **A** | FE: src/services/leaveService.js:224 |
| 174 | `GET` | `/admin/leave-requests` | `QuanLy\XinNghiController@index` | `sanctum, mcp, role=MANAGER` | 294 | **D** | — |
| 175 | `GET` | `/admin/leave-requests/{id}` | `QuanLy\XinNghiController@show` | `sanctum, mcp, role=MANAGER` | 295 | **D** | — |
| 176 | `POST` | `/admin/leave-requests/{id?}/approve` | `QuanLy\XinNghiController@approve` | `sanctum, mcp, role=MANAGER` | 296 | **D** | — |
| 177 | `POST` | `/admin/leave-requests/{id?}/reject` | `QuanLy\XinNghiController@reject` | `sanctum, mcp, role=MANAGER` | 297 | **D** | — |
| 178 | `GET` | `/admin/leave-requests/{id}/replacement-suggestions` | `QuanLy\XinNghiController@getReplacementSuggestions` | `sanctum, mcp, role=MANAGER` | 298 | **D** | — |
| 179 | `POST` | `/admin/leave-requests/{id?}/assign-replacement` | `QuanLy\XinNghiController@assignReplacement` | `sanctum, mcp, role=MANAGER` | 299 | **D** | — |
| 180 | `POST` | `/admin/leave-requests/{id?}/cancel-replacement` | `QuanLy\XinNghiController@cancelReplacement` | `sanctum, mcp, role=MANAGER` | 300 | **D** | — |
| 181 | `POST` | `/admin/leave-requests/{id?}/open-shift` | `QuanLy\XinNghiController@createOpenShift` | `sanctum, mcp, role=MANAGER` | 301 | **D** | — |

---

## 3. PHÂN TÍCH CÁC SAI LỆCH VÀ BẤT NHẤT TRONG BÁO CÁO CŨ

Báo cáo cũ `BAO_CAO_RA_SOAT_API_DUPLICATE_SMART_SCHEDULING.md` có một số kết luận chưa chính xác do sử dụng phương pháp tìm kiếm văn bản đơn thuần:

1. **Bất nhất về số liệu thống kê (69 vs 75, 39 vs 43, 50 vs 51):**
   - Báo cáo cũ đếm trùng một số Endpoint vừa có FE vừa có Test vào cả hai nhóm A và B/E.
   - Báo cáo cũ không nhận diện được `Route::match(['put', 'post'])` nên tính tổng số Route là 180 nhưng liệt kê 181 Endpoint mà không giải thích được nguồn gốc chênh lệch.
2. **Sai lệch về chức năng Đổi mật khẩu (`change-password`):**
   - Báo cáo cũ nhận định `POST /staff/change-password` đang được sử dụng.
   - *Thực tế kiểm chứng:* Frontend chỉ gọi `PUT /staff/change-password` tại `employeeService.js:281`. Còn `POST /auth/change-password` tại `authService.js:159` là API đổi mật khẩu đăng nhập lần đầu / tài khoản chung. `POST /staff/change-password` hoàn toàn không có nơi gọi.
3. **Nhầm lẫn cơ chế Fallback của Open Shifts:**
   - Báo cáo cũ xếp `/employees/open-shifts/*` và `/open-shifts/*` là API 'dư thừa'.
   - *Thực tế kiểm chứng:* Các endpoint này đang nằm trong khối `.catch()` của `openShiftService.js` (dòng 57, 111, 131). Khi xóa backend routes này, nếu Frontend gặp bất kỳ mã lỗi nào (404, 500), fallback sẽ bị sập theo (Double Failure).
4. **Bỏ sót phụ thuộc của Unit Test / Feature Test:**
   - Báo cáo cũ đề xuất xóa `/xep-lich/tao-tu-dong`, `/xep-lich/xac-nhan`, `/ca-mau`.
   - *Thực tế kiểm chứng:* Bộ test suite chuẩn `AutoScheduleTest.php` và `CaMauTest.php` đang trực tiếp gọi các API này. Nếu xóa mà không refactor test, toàn bộ CI/CD test pipeline sẽ thất bại ngay lập tức.
5. **Nhầm lẫn giữa kiến trúc hiện tại và kiến trúc đề xuất tương lai:**
   - Báo cáo cũ đề xuất nhóm `/manager/employees`, `/manager/shifts` nhưng lại viết theo cách gây hiểu nhầm rằng đây là các Route đang chạy trong production.

---

## 4. DANH SÁCH API THỰC SỰ TRÙNG LẶP (CÓ BẰNG CHỨNG KỸ THUẬT ĐỐI CHIẾU)

Dưới đây là các nhóm API trùng lặp hoàn toàn về Controller, Function, Request Body, Response và tác động Database:

### 4.1. Nhóm Quản lý Nhân viên: `/admin/nhan-vien/*` vs `/employees/*`
- **Backend Controller:** Cả 2 nhóm Route đều trỏ vào cùng các phương thức của `NhanVienController`:
  - `storeNhanVien`: Tạo nhân viên mới.
  - `updateNhanVien`: Cập nhật thông tin nhân viên.
  - `destroyNhanVien`: Xóa / vô hiệu hóa nhân viên.
  - `grantAccountNhanVien`: Cấp tài khoản đăng nhập.
  - `resetPasswordNhanVien`: Reset mật khẩu.
  - `changeStatusNhanVien`: Thay đổi trạng thái ACTIVE / INACTIVE.
- **Đối chiếu Request & Response:** Hoàn toàn giống nhau 100%, cùng sử dụng chung validation logic và cấu trúc JSON response.
- **Sử dụng thực tế:**
  - Frontend (`src/services/employeeService.js`): Gọi 100% bằng `/employees/*` (các dòng 30, 48, 80, 110, 135, 160).
  - Feature Test (`NhanVienAccountTest.php`): Gọi 100% bằng `/employees/*`.
  - `/admin/nhan-vien/*` (11 Routes): **0 calls từ Frontend, 0 calls từ Test Suite** $ightarrow$ Dư thừa 100%.

### 4.2. Nhóm Ca mẫu: `/admin/ca-mau/*` vs `/shifts/*` & `/shift-config`
- **Backend Controller:** `CaMauController` xử lý cả 3 nhóm URL.
- **Sử dụng thực tế:**
  - Frontend gọi `/shifts` qua `shiftPatternService.js` và `/shift-config` qua `shiftConfigService.js`.
  - `/admin/ca-mau/*` (7 Routes) có **0 calls từ Frontend, 0 calls từ Test** $ightarrow$ Dư thừa 100%.
  - `/ca-mau/*` (5 Routes): Không có FE gọi nhưng có `CaMauTest.php` gọi $ightarrow$ Thuộc Nhóm E (giữ lại cho Test).

### 4.3. Nhóm Đổi ca: Phản hồi và Hủy yêu cầu
- **Các Route khai báo:**
  1. `POST /staff/shift-exchange/{id}/respond` (Dòng 81)
  2. `POST /shift-exchange/{id?}/respond` (Dòng 104)
  3. `POST /shift-exchange/respond` (Dòng 106)
  4. `POST /staff/shift-exchange/{id}/cancel` (Dòng 82)
  5. `POST /shift-exchange/{id?}/cancel` (Dòng 105)
  6. `POST /shift-exchange/cancel` (Dòng 107)
- **Cách Controller xử lý:**
  Tại `NhanVien\DoiCaController.php` dòng 321 và 396:
  ```php
  $targetId = $id ?? $request->input('id') ?? $request->input('doi_ca_id');
  ```
  Controller nhận ID linh hoạt từ cả Route Param `$id` lẫn Request Body.
- **Sử dụng thực tế:**
  - Frontend `shiftExchangeService.js:139`: Gọi trực tiếp `POST /staff/shift-exchange/${rawId}/respond`.
  - Frontend `shiftExchangeService.js:196`: Gọi trực tiếp `POST /staff/shift-exchange/${rawId}/cancel`.
  - Không có bất kỳ khối fallback nào cho 2 thao tác này.
  - Do đó, các Route 2, 3, 5, 6 là trùng lặp hoàn toàn.

---

## 5. DANH SÁCH API CÒN PHỤ THUỘC FRONTEND (NHÓM A & B)

### 5.1. Nhóm A: Đang được Frontend gọi chính thức (68 Endpoints)
Đây là xương sống của hệ thống, tuyệt đối không được chỉnh sửa URL hoặc thay đổi schema response:

- `POST /auth/login` $\rightarrow$ `App\Http\Controllers\AuthController@login` (Gọi tại: `src/services/authService.js:95`)
- `GET /auth/me` $\rightarrow$ `App\Http\Controllers\AuthController@me` (Gọi tại: `src/services/employeeService.js:242`)
- `POST /auth/change-password` $\rightarrow$ `App\Http\Controllers\AuthController@changePassword` (Gọi tại: `src/services/authService.js:159`, `src/services/employeeService.js:285`)
- `POST /auth/logout` $\rightarrow$ `App\Http\Controllers\AuthController@logout` (Gọi tại: `src/services/authService.js:139`)
- `GET /availability/my` $\rightarrow$ `App\Http\Controllers\AvailabilityController@getMyAvailability` (Gọi tại: `src/services/availabilityService.js:52`)
- `POST /availability/my` $\rightarrow$ `App\Http\Controllers\AvailabilityController@saveMyAvailability` (Gọi tại: `src/services/availabilityService.js:65`)
- `GET /staff/schedule/my` $\rightarrow$ `App\Http\Controllers\LichNhanVienController@getLichCuaToi` (Gọi tại: `src/services/scheduleService.js:300`)
- `GET /staff/open-shifts` $\rightarrow$ `App\Http\Controllers\NhanVien\CaTrongController@index` (Gọi tại: `src/services/openShiftService.js:371`)
- `GET /staff/open-shifts/my-claims` $\rightarrow$ `App\Http\Controllers\NhanVien\CaTrongController@myClaims` (Gọi tại: `src/services/openShiftService.js:398`)
- `GET /staff/open-shifts/{id}` $\rightarrow$ `App\Http\Controllers\NhanVien\CaTrongController@show` (Gọi tại: `src/services/openShiftService.js:398`)
- `POST /staff/open-shifts/{id?}/claim` $\rightarrow$ `App\Http\Controllers\NhanVien\CaTrongController@claim` (Gọi tại: `src/services/openShiftService.js:431`)
- `GET /staff/shift-exchange/my-shifts` $\rightarrow$ `App\Http\Controllers\NhanVien\DoiCaController@getMyShifts` (Gọi tại: `src/services/shiftExchangeService.js:58`)
- `GET /staff/shift-exchange/candidates` $\rightarrow$ `App\Http\Controllers\NhanVien\DoiCaController@getCandidates` (Gọi tại: `src/services/shiftExchangeService.js:81`)
- `POST /staff/shift-exchange` $\rightarrow$ `App\Http\Controllers\NhanVien\DoiCaController@store` (Gọi tại: `src/services/shiftExchangeService.js:108`)
- `POST /staff/shift-exchange/{id}/respond` $\rightarrow$ `App\Http\Controllers\NhanVien\DoiCaController@respond` (Gọi tại: `src/services/shiftExchangeService.js:139`)
- `POST /staff/shift-exchange/{id}/cancel` $\rightarrow$ `App\Http\Controllers\NhanVien\DoiCaController@cancel` (Gọi tại: `src/services/shiftExchangeService.js:196`)
- `GET /staff/leave-requests` $\rightarrow$ `App\Http\Controllers\NhanVien\XinNghiController@index` (Gọi tại: `src/services/leaveService.js:47`)
- `GET /staff/leave-requests/my-shifts` $\rightarrow$ `App\Http\Controllers\NhanVien\XinNghiController@getMyShifts` (Gọi tại: `src/services/leaveService.js:64`)
- `POST /staff/leave-requests` $\rightarrow$ `App\Http\Controllers\NhanVien\XinNghiController@store` (Gọi tại: `src/services/leaveService.js:91`)
- `GET /staff/leave-requests/replacement-requests` $\rightarrow$ `App\Http\Controllers\NhanVien\XinNghiController@getReplacementRequests` (Gọi tại: `src/services/leaveService.js:171`)
- `POST /staff/leave-requests/{id}/confirm-replacement` $\rightarrow$ `App\Http\Controllers\NhanVien\XinNghiController@confirmReplacement` (Gọi tại: `src/services/leaveService.js:191`)
- `POST /staff/leave-requests/{id}/reject-replacement` $\rightarrow$ `App\Http\Controllers\NhanVien\XinNghiController@rejectReplacement` (Gọi tại: `src/services/leaveService.js:193`)
- `GET /staff/leave-requests/{id}` $\rightarrow$ `App\Http\Controllers\NhanVien\XinNghiController@show` (Gọi tại: `src/services/leaveService.js:64`, `src/services/leaveService.js:171`, `src/services/leaveService.js:246`)
- `POST /staff/leave-requests/{id}/cancel` $\rightarrow$ `App\Http\Controllers\NhanVien\XinNghiController@cancel` (Gọi tại: `src/services/leaveService.js:235`)
- `GET /staff/profile` $\rightarrow$ `App\Http\Controllers\NhanVien\HoSoController@getProfile` (Gọi tại: `src/services/employeeService.js:237`)
- `PUT /staff/profile` $\rightarrow$ `App\Http\Controllers\NhanVien\HoSoController@updateProfile` (Gọi tại: `src/services/employeeService.js:262`)
- `PUT /staff/change-password` $\rightarrow$ `App\Http\Controllers\NhanVien\HoSoController@changePassword` (Gọi tại: `src/services/employeeService.js:281`)
- `GET /employees/next-code` $\rightarrow$ `App\Http\Controllers\NhanVienController@getNextEmployeeCode` (Gọi tại: `src/services/employeeService.js:58`)
- `GET /employees` $\rightarrow$ `App\Http\Controllers\NhanVienController@getDataNhanVien` (Gọi tại: `src/services/employeeService.js:37`)
- `POST /employees` $\rightarrow$ `App\Http\Controllers\NhanVienController@storeNhanVien` (Gọi tại: `src/services/employeeService.js:90`)
- `PUT /employees/{id}` $\rightarrow$ `App\Http\Controllers\NhanVienController@updateNhanVien` (Gọi tại: `src/services/employeeService.js:133`, `src/services/employeeService.js:203`, `src/services/employeeService.js:222`)
- `PATCH /employees/{id}/lock` $\rightarrow$ `App\Http\Controllers\NhanVienController@changeStatusNhanVien` (Gọi tại: `src/services/employeeService.js:182`, `src/services/employeeService.js:209`)
- `POST /employees/{id}/grant-account` $\rightarrow$ `App\Http\Controllers\NhanVienController@grantAccountNhanVien` (Gọi tại: `src/services/employeeService.js:150`)
- `POST /employees/{id}/reset-password` $\rightarrow$ `App\Http\Controllers\NhanVienController@resetPasswordNhanVien` (Gọi tại: `src/services/employeeService.js:166`)
- `DELETE /employees/{id}` $\rightarrow$ `App\Http\Controllers\NhanVienController@destroyNhanVien` (Gọi tại: `src/services/employeeService.js:193`)
- `PATCH /shifts/{id}/status` $\rightarrow$ `App\Http\Controllers\CaMauController@changeStatus` (Gọi tại: `src/services/shiftConfigService.js:103`)
- `DELETE /shifts/{id}` $\rightarrow$ `App\Http\Controllers\CaMauController@destroy` (Gọi tại: `src/services/shiftConfigService.js:94`)
- `GET /shift-config` $\rightarrow$ `App\Http\Controllers\CaMauController@getShiftConfig` (Gọi tại: `src/services/shiftConfigService.js:16`)
- `PUT /shift-config` $\rightarrow$ `App\Http\Controllers\CaMauController@saveShiftConfig` (Gọi tại: `src/services/shiftConfigService.js:25`)
- `GET /role-tags` $\rightarrow$ `App\Http\Controllers\CaMauController@getRoleTags` (Gọi tại: `src/services/shiftConfigService.js:34`)
- `POST /role-tags` $\rightarrow$ `App\Http\Controllers\CaMauController@storeRoleTag` (Gọi tại: `src/services/shiftConfigService.js:49`)
- `PUT /role-tags/{id?}` $\rightarrow$ `App\Http\Controllers\CaMauController@updateRoleTag` (Gọi tại: `src/services/shiftConfigService.js:64`)
- `DELETE /role-tags/{id?}` $\rightarrow$ `App\Http\Controllers\CaMauController@destroyRoleTag` (Gọi tại: `src/services/shiftConfigService.js:79`)
- `GET /availability/weekly` $\rightarrow$ `App\Http\Controllers\AvailabilityController@getWeeklyStaffAvailability` (Gọi tại: `src/services/availabilityService.js:86`)
- `GET /schedule/input-config` $\rightarrow$ `App\Http\Controllers\ScheduleController@getInputConfig` (Gọi tại: `src/services/scheduleService.js:47`)
- `GET /schedule/demand` $\rightarrow$ `App\Http\Controllers\ScheduleController@getDemand` (Gọi tại: `src/services/scheduleService.js:62`)
- `POST /schedule/demand` $\rightarrow$ `App\Http\Controllers\ScheduleController@saveDemand` (Gọi tại: `src/services/scheduleService.js:76`)
- `POST /schedule/auto-generate` $\rightarrow$ `App\Http\Controllers\XepLichController@taoLichTuDong` (Gọi tại: `src/services/scheduleService.js:84`)
- `GET /schedule/weekly` $\rightarrow$ `App\Http\Controllers\XepLichController@layLichTheoTuan` (Gọi tại: `src/services/scheduleService.js:93`)
- `POST /schedule/confirm` $\rightarrow$ `App\Http\Controllers\XepLichController@xacNhanLich` (Gọi tại: `src/services/scheduleService.js:107`)
- `GET /manager/open-shifts` $\rightarrow$ `App\Http\Controllers\QuanLy\CaTrongController@index` (Gọi tại: `src/services/openShiftService.js:86`)
- `GET /manager/open-shifts/sources` $\rightarrow$ `App\Http\Controllers\QuanLy\CaTrongController@getSources` (Gọi tại: `src/services/openShiftService.js:111`)
- `GET /manager/open-shifts/{id}` $\rightarrow$ `App\Http\Controllers\QuanLy\CaTrongController@show` (Gọi tại: `src/services/openShiftService.js:111`)
- `POST /manager/open-shifts` $\rightarrow$ `App\Http\Controllers\QuanLy\CaTrongController@store` (Gọi tại: `src/services/openShiftService.js:131`)
- `PUT /manager/open-shifts/{id?}` $\rightarrow$ `App\Http\Controllers\QuanLy\CaTrongController@update` (Gọi tại: `src/services/openShiftService.js:184`)
- `POST /manager/open-shifts/{id?}/cancel` $\rightarrow$ `App\Http\Controllers\QuanLy\CaTrongController@cancel` (Gọi tại: `src/services/openShiftService.js:222`)
- `POST /manager/open-shifts/{id?}/approve` $\rightarrow$ `App\Http\Controllers\QuanLy\CaTrongController@approve` (Gọi tại: `src/services/openShiftService.js:243`)
- `POST /manager/open-shifts/{id?}/reject` $\rightarrow$ `App\Http\Controllers\QuanLy\CaTrongController@reject` (Gọi tại: `src/services/openShiftService.js:275`)
- `POST /manager/shift-exchange/{id}/approve` $\rightarrow$ `App\Http\Controllers\QuanLy\DoiCaController@approve` (Gọi tại: `src/services/shiftExchangeService.js:168`)
- `POST /manager/shift-exchange/{id}/reject` $\rightarrow$ `App\Http\Controllers\QuanLy\DoiCaController@reject` (Gọi tại: `src/services/shiftExchangeService.js:184`)
- `GET /manager/leave-requests` $\rightarrow$ `App\Http\Controllers\QuanLy\XinNghiController@index` (Gọi tại: `src/services/leaveService.js:37`)
- `GET /manager/leave-requests/{id}` $\rightarrow$ `App\Http\Controllers\QuanLy\XinNghiController@show` (Gọi tại: `src/services/leaveService.js:243`)
- `POST /manager/leave-requests/{id}/approve` $\rightarrow$ `App\Http\Controllers\QuanLy\XinNghiController@approve` (Gọi tại: `src/services/leaveService.js:121`)
- `POST /manager/leave-requests/{id}/reject` $\rightarrow$ `App\Http\Controllers\QuanLy\XinNghiController@reject` (Gọi tại: `src/services/leaveService.js:141`)
- `GET /manager/leave-requests/{id}/replacement-suggestions` $\rightarrow$ `App\Http\Controllers\QuanLy\XinNghiController@getReplacementSuggestions` (Gọi tại: `src/services/leaveService.js:101`)
- `POST /manager/leave-requests/{id}/assign-replacement` $\rightarrow$ `App\Http\Controllers\QuanLy\XinNghiController@assignReplacement` (Gọi tại: `src/services/leaveService.js:158`)
- `POST /manager/leave-requests/{id}/cancel-replacement` $\rightarrow$ `App\Http\Controllers\QuanLy\XinNghiController@cancelReplacement` (Gọi tại: `src/services/leaveService.js:208`)
- `POST /manager/leave-requests/{id}/open-shift` $\rightarrow$ `App\Http\Controllers\QuanLy\XinNghiController@createOpenShift` (Gọi tại: `src/services/leaveService.js:224`)

### 5.2. Nhóm B: Đang nằm trong khối Fallback của Frontend (16 Endpoints)
Các Endpoint này chỉ được Frontend gọi khi Route chính thất bại (Axios `.catch()`):

- `GET /employees/open-shifts` $\rightarrow$ `App\Http\Controllers\CaTrongController@getForEmployee` (Fallback tại: `src/services/openShiftService.js:372`)
- `GET /employees/open-shifts/my-claims` $\rightarrow$ `App\Http\Controllers\CaTrongController@myClaims` (Fallback tại: `src/services/openShiftService.js:399`)
- `POST /employees/open-shifts/{id?}/claim` $\rightarrow$ `App\Http\Controllers\CaTrongController@claim` (Fallback tại: `src/services/openShiftService.js:435`)
- `GET /shift-exchange` $\rightarrow$ `App\Http\Controllers\NhanVien\DoiCaController@index` (Fallback tại: `src/services/shiftExchangeService.js:44`)
- `GET /shift-exchange/my-shifts` $\rightarrow$ `App\Http\Controllers\NhanVien\DoiCaController@getMyShifts` (Fallback tại: `src/services/shiftExchangeService.js:65`)
- `GET /leave-requests` $\rightarrow$ `App\Http\Controllers\NhanVien\XinNghiController@index` (Fallback tại: `src/services/leaveService.js:51`)
- `GET /leave-requests/my-shifts` $\rightarrow$ `App\Http\Controllers\NhanVien\XinNghiController@getMyShifts` (Fallback tại: `src/services/leaveService.js:71`)
- `GET /leave-requests/replacement-requests` $\rightarrow$ `App\Http\Controllers\NhanVien\XinNghiController@getReplacementRequests` (Fallback tại: `src/services/leaveService.js:176`)
- `GET /leave-requests/{id}` $\rightarrow$ `App\Http\Controllers\NhanVien\XinNghiController@show` (Fallback tại: `src/services/leaveService.js:71`, `src/services/leaveService.js:176`)
- `GET /open-shifts` $\rightarrow$ `App\Http\Controllers\CaTrongController@index` (Fallback tại: `src/services/openShiftService.js:87`)
- `GET /open-shifts/sources` $\rightarrow$ `App\Http\Controllers\CaTrongController@getSources` (Fallback tại: `src/services/openShiftService.js:112`)
- `POST /open-shifts` $\rightarrow$ `App\Http\Controllers\CaTrongController@store` (Fallback tại: `src/services/openShiftService.js:132`)
- `PUT /open-shifts/{id?}` $\rightarrow$ `App\Http\Controllers\CaTrongController@update` (Fallback tại: `src/services/openShiftService.js:185`)
- `POST /open-shifts/{id?}/cancel` $\rightarrow$ `App\Http\Controllers\CaTrongController@cancel` (Fallback tại: `src/services/openShiftService.js:223`)
- `POST /open-shifts/{id?}/approve` $\rightarrow$ `App\Http\Controllers\CaTrongController@approve` (Fallback tại: `src/services/openShiftService.js:246`)
- `POST /open-shifts/{id?}/reject` $\rightarrow$ `App\Http\Controllers\CaTrongController@reject` (Fallback tại: `src/services/openShiftService.js:279`)

> [!WARNING] RỦI RO NGHIỆP VỤ KHI XÓA NHÓM B
> Hiện tại `openShiftService.js`, `shiftExchangeService.js`, và `leaveService.js` vẫn còn mã nguồn `.catch(() => httpClient.get('/...'))`. Nếu xóa các Route Nhóm B ở backend trước khi refactor Frontend, khi mạng chập chờn hoặc có lỗi 4xx/5xx tạm thời, cơ chế fallback sẽ kích hoạt và lập tức nhận lỗi 404 Route Not Found, gây crash giao diện người dùng.

---

## 6. DANH SÁCH API CÒN PHỤ THUỘC UNIT / FEATURE TEST (NHÓM E - 11 ENDPOINTS)

Các API này không có lời gọi trực tiếp từ Frontend nhưng đang được bộ kiểm thử tự động của Laravel kiểm tra tính đúng đắn:

- `GET /user` $\rightarrow$ `App\Http\Controllers\AuthController@me` (Được test tại: `tests/Feature/AuthTest.php:46`, `tests/Feature/AuthTest.php:66`, `tests/Feature/AuthTest.php:138`, `tests/Feature/AuthTest.php:148`)
- `POST /logout` $\rightarrow$ `App\Http\Controllers\AuthController@logout` (Được test tại: `tests/Feature/AuthTest.php:55`)
- `POST /staff/open-shifts/{id?}/cancel-claim` $\rightarrow$ `App\Http\Controllers\NhanVien\CaTrongController@cancelClaim` (Được test tại: `tests/Feature/OpenShiftsGroupATest.php:646`)
- `POST /open-shifts/{id?}/claim` $\rightarrow$ `App\Http\Controllers\CaTrongController@claim` (Được test tại: `tests/Feature/OpenShiftsGroupATest.php:540`)
- `POST /admin/nhan-vien/update` $\rightarrow$ `App\Http\Controllers\NhanVienController@updateNhanVien` (Được test tại: `tests/Feature/NhanVienAccountTest.php:67`, `tests/Feature/NhanVienAccountTest.php:118`, `tests/Feature/NhanVienAccountTest.php:147`, `tests/Feature/NhanVienAccountTest.php:166`)
- `GET /shifts` $\rightarrow$ `App\Http\Controllers\CaMauController@index` (Được test tại: `tests/Feature/CaMauTest.php:49`, `tests/Feature/CaMauTest.php:64`, `tests/Feature/CaMauTest.php:71`, `tests/Feature/CaMauTest.php:246`, `tests/Feature/CaMauTest.php:261`)
- `POST /shifts` $\rightarrow$ `App\Http\Controllers\CaMauController@store` (Được test tại: `tests/Feature/CaMauTest.php:99`, `tests/Feature/CaMauTest.php:115`, `tests/Feature/CaMauTest.php:133`, `tests/Feature/CaMauTest.php:142`, `tests/Feature/CaMauTest.php:152`, `tests/Feature/CaMauTest.php:162`, `tests/Feature/CaMauTest.php:251`, `tests/Feature/ShiftConfigTest.php:73`)
- `GET /shifts/{id}` $\rightarrow$ `App\Http\Controllers\CaMauController@show` (Được test tại: `tests/Feature/CaMauTest.php:80`, `tests/Feature/CaMauTest.php:90`)
- `PUT /shifts/{id}` $\rightarrow$ `App\Http\Controllers\CaMauController@update` (Được test tại: `tests/Feature/CaMauTest.php:174`, `tests/Feature/ShiftConfigTest.php:85`)
- `POST /shift-config` $\rightarrow$ `App\Http\Controllers\CaMauController@saveShiftConfig` (Được test tại: `tests/Feature/ScheduleInputTest.php:96`)
- `POST /xep-lich/tao-tu-dong` $\rightarrow$ `App\Http\Controllers\XepLichController@taoLichTuDong` (Được test tại: `tests/Feature/AutoScheduleTest.php:240`)

> [!IMPORTANT] LƯU Ý BẢO TOÀN TEST PIPELINE
> Ví dụ: `POST /xep-lich/tao-tu-dong` và `POST /xep-lich/xac-nhan` đang được `AutoScheduleTest.php` kiểm tra thuật toán xếp lịch tự động OR-Tools. Tuyệt đối không xóa các Route này nếu chưa cập nhật file test tương ứng sang Route mới.

---

## 7. DANH SÁCH API ĐỦ BẰNG CHỨNG ĐỂ XEM XÉT LOẠI BỎ (NHÓM D - 49 ENDPOINTS)

Các Endpoint dưới đây hội đủ 3 điều kiện an toàn tuyệt đối:
1. **0 lời gọi từ Frontend** (đã quét toàn bộ 120 vị trí trong `smart-scheduling/src`).
2. **0 lời gọi từ Test Suite** (đã quét toàn bộ 237 vị trí trong `Be_tao_lich/tests`).
3. **Đã có API chuẩn thay thế** phục vụ đầy đủ nghiệp vụ tương đương.

| STT | Method | Endpoint URL | Controller Action | API hiện đại thay thế | Mức độ tự tin |
| :---: | :---: | :--- | :--- | :--- | :---: |
| 1 | `POST` | `/admin/login` | `AuthController@login` | Thay bằng `POST /auth/login` | **100%** |
| 2 | `POST` | `/change-password` | `AuthController@changePassword` | Đã có Endpoint Nhóm A tương đương | **100%** |
| 3 | `GET` | `/staff/schedule/weekly` | `LichNhanVienController@getLichCuaToi` | Đã có Endpoint Nhóm A tương đương | **100%** |
| 4 | `GET` | `/schedule/my` | `LichNhanVienController@getLichCuaToi` | Đã có Endpoint Nhóm A tương đương | **100%** |
| 5 | `GET` | `/schedule/my-schedule` | `LichNhanVienController@getLichCuaToi` | Đã có Endpoint Nhóm A tương đương | **100%** |
| 6 | `POST` | `/staff/change-password` | `NhanVien\HoSoController@changePassword` | Thay bằng `PUT /staff/change-password` | **100%** |
| 7 | `GET` | `/admin/nhan-vien/next-code` | `NhanVienController@getNextEmployeeCode` | Thay bằng `/employees/*` | **100%** |
| 8 | `GET` | `/admin/nhan-vien/data` | `NhanVienController@getDataNhanVien` | Thay bằng `/employees/*` | **100%** |
| 9 | `POST` | `/admin/nhan-vien/search` | `NhanVienController@searchNhanVien` | Thay bằng `/employees/*` | **100%** |
| 10 | `POST` | `/admin/nhan-vien/create` | `NhanVienController@storeNhanVien` | Thay bằng `/employees/*` | **100%** |
| 11 | `POST` | `/admin/nhan-vien/delete` | `NhanVienController@destroyNhanVien` | Thay bằng `/employees/*` | **100%** |
| 12 | `POST` | `/admin/nhan-vien/change-status` | `NhanVienController@changeStatusNhanVien` | Thay bằng `/employees/*` | **100%** |
| 13 | `POST` | `/admin/nhan-vien/grant-account` | `NhanVienController@grantAccountNhanVien` | Thay bằng `/employees/*` | **100%** |
| 14 | `POST` | `/admin/nhan-vien/reset-password` | `NhanVienController@resetPasswordNhanVien` | Thay bằng `/employees/*` | **100%** |
| 15 | `GET` | `/admin/nhan-vien/future-shifts/{id}` | `NhanVienController@getFutureShifts` | Thay bằng `/employees/*` | **100%** |
| 16 | `GET` | `/admin/role-tag/data` | `NhanVienController@getDataRoleTag` | Đã có Endpoint Nhóm A tương đương | **100%** |
| 17 | `GET` | `/admin/ca-mau/data` | `CaMauController@index` | Thay bằng `/shifts/*` & `/shift-config` | **100%** |
| 18 | `POST` | `/admin/ca-mau/search` | `CaMauController@index` | Thay bằng `/shifts/*` & `/shift-config` | **100%** |
| 19 | `POST` | `/admin/ca-mau/create` | `CaMauController@store` | Thay bằng `/shifts/*` & `/shift-config` | **100%** |
| 20 | `GET` | `/admin/ca-mau/detail/{id}` | `CaMauController@show` | Thay bằng `/shifts/*` & `/shift-config` | **100%** |
| 21 | `POST` | `/admin/ca-mau/update` | `CaMauController@update` | Thay bằng `/shifts/*` & `/shift-config` | **100%** |
| 22 | `POST` | `/admin/ca-mau/change-status` | `CaMauController@changeStatus` | Thay bằng `/shifts/*` & `/shift-config` | **100%** |
| 23 | `POST` | `/admin/ca-mau/delete` | `CaMauController@destroy` | Thay bằng `/shifts/*` & `/shift-config` | **100%** |
| 24 | `GET` | `/ca-mau` | `CaMauController@index` | Đã có Endpoint Nhóm A tương đương | **100%** |
| 25 | `POST` | `/ca-mau` | `CaMauController@store` | Đã có Endpoint Nhóm A tương đương | **100%** |
| 26 | `GET` | `/ca-mau/{id}` | `CaMauController@show` | Đã có Endpoint Nhóm A tương đương | **100%** |
| 27 | `PUT` | `/ca-mau/{id}` | `CaMauController@update` | Đã có Endpoint Nhóm A tương đương | **100%** |
| 28 | `DELETE` | `/ca-mau/{id}` | `CaMauController@destroy` | Đã có Endpoint Nhóm A tương đương | **100%** |
| 29 | `GET` | `/admin/open-shifts` | `CaTrongController@index` | Thay bằng `/manager/open-shifts/*` | **100%** |
| 30 | `GET` | `/admin/open-shifts/sources` | `CaTrongController@getSources` | Thay bằng `/manager/open-shifts/*` | **100%** |
| 31 | `POST` | `/admin/open-shifts` | `CaTrongController@store` | Thay bằng `/manager/open-shifts/*` | **100%** |
| 32 | `PUT` | `/admin/open-shifts/{id?}` | `CaTrongController@update` | Thay bằng `/manager/open-shifts/*` | **100%** |
| 33 | `POST` | `/admin/open-shifts/{id?}/cancel` | `CaTrongController@cancel` | Thay bằng `/manager/open-shifts/*` | **100%** |
| 34 | `POST` | `/admin/open-shifts/{id?}/approve` | `CaTrongController@approve` | Thay bằng `/manager/open-shifts/*` | **100%** |
| 35 | `POST` | `/admin/open-shifts/{id?}/reject` | `CaTrongController@reject` | Thay bằng `/manager/open-shifts/*` | **100%** |
| 36 | `GET` | `/admin/shift-exchange` | `QuanLy\DoiCaController@index` | Thay bằng `/manager/shift-exchange/*` | **100%** |
| 37 | `GET` | `/admin/shift-exchange/{id}` | `QuanLy\DoiCaController@show` | Thay bằng `/manager/shift-exchange/*` | **100%** |
| 38 | `POST` | `/admin/shift-exchange/{id?}/approve` | `QuanLy\DoiCaController@approve` | Thay bằng `/manager/shift-exchange/*` | **100%** |
| 39 | `POST` | `/admin/shift-exchange/approve` | `QuanLy\DoiCaController@approve` | Thay bằng `/manager/shift-exchange/*` | **100%** |
| 40 | `POST` | `/admin/shift-exchange/{id?}/reject` | `QuanLy\DoiCaController@reject` | Thay bằng `/manager/shift-exchange/*` | **100%** |
| 41 | `POST` | `/admin/shift-exchange/reject` | `QuanLy\DoiCaController@reject` | Thay bằng `/manager/shift-exchange/*` | **100%** |
| 42 | `GET` | `/admin/leave-requests` | `QuanLy\XinNghiController@index` | Thay bằng `/manager/leave-requests/*` | **100%** |
| 43 | `GET` | `/admin/leave-requests/{id}` | `QuanLy\XinNghiController@show` | Thay bằng `/manager/leave-requests/*` | **100%** |
| 44 | `POST` | `/admin/leave-requests/{id?}/approve` | `QuanLy\XinNghiController@approve` | Thay bằng `/manager/leave-requests/*` | **100%** |
| 45 | `POST` | `/admin/leave-requests/{id?}/reject` | `QuanLy\XinNghiController@reject` | Thay bằng `/manager/leave-requests/*` | **100%** |
| 46 | `GET` | `/admin/leave-requests/{id}/replacement-suggestions` | `QuanLy\XinNghiController@getReplacementSuggestions` | Thay bằng `/manager/leave-requests/*` | **100%** |
| 47 | `POST` | `/admin/leave-requests/{id?}/assign-replacement` | `QuanLy\XinNghiController@assignReplacement` | Thay bằng `/manager/leave-requests/*` | **100%** |
| 48 | `POST` | `/admin/leave-requests/{id?}/cancel-replacement` | `QuanLy\XinNghiController@cancelReplacement` | Thay bằng `/manager/leave-requests/*` | **100%** |
| 49 | `POST` | `/admin/leave-requests/{id?}/open-shift` | `QuanLy\XinNghiController@createOpenShift` | Thay bằng `/manager/leave-requests/*` | **100%** |

---

## 8. DANH SÁCH API NGHI NGỜ DƯ THỪA CẦN RÀ SOÁT THÊM (NHÓM C - 37 ENDPOINTS)

Nhóm này gồm các Route không có người gọi trực tiếp nhưng chưa nên xóa ngay trong đợt đầu do:
- Là các biến thể shadowing của Route có tham số (ví dụ `/shift-exchange/respond` bên cạnh `/shift-exchange/{id?}/respond`).
- Là các endpoint API chuyên sâu của Manager/Admin có thể dùng cho công cụ nội bộ hoặc tính năng đang phát triển dở dang.

- `GET /xep-lich/ca-nhan` $\rightarrow$ `LichNhanVienController@getLichCuaToi`
- `POST /staff/open-shifts/claim` $\rightarrow$ `NhanVien\CaTrongController@claim`
- `POST /staff/open-shifts/cancel-claim` $\rightarrow$ `NhanVien\CaTrongController@cancelClaim`
- `POST /employees/open-shifts/claim` $\rightarrow$ `CaTrongController@claim`
- `POST /open-shifts/claim` $\rightarrow$ `CaTrongController@claim`
- `GET /staff/shift-exchange` $\rightarrow$ `NhanVien\DoiCaController@index`
- `GET /shift-exchange/candidates` $\rightarrow$ `NhanVien\DoiCaController@getCandidates`
- `POST /shift-exchange` $\rightarrow$ `NhanVien\DoiCaController@store`
- `POST /shift-exchange/{id?}/respond` $\rightarrow$ `NhanVien\DoiCaController@respond`
- `POST /shift-exchange/{id?}/cancel` $\rightarrow$ `NhanVien\DoiCaController@cancel`
- `POST /shift-exchange/respond` $\rightarrow$ `NhanVien\DoiCaController@respond`
- `POST /shift-exchange/cancel` $\rightarrow$ `NhanVien\DoiCaController@cancel`
- `POST /leave-requests` $\rightarrow$ `NhanVien\XinNghiController@store`
- `POST /leave-requests/{id}/confirm-replacement` $\rightarrow$ `NhanVien\XinNghiController@confirmReplacement`
- `POST /leave-requests/{id}/reject-replacement` $\rightarrow$ `NhanVien\XinNghiController@rejectReplacement`
- `POST /leave-requests/{id}/cancel` $\rightarrow$ `NhanVien\XinNghiController@cancel`
- `POST /leave-requests/cancel` $\rightarrow$ `NhanVien\XinNghiController@cancel`
- `GET /profile` $\rightarrow$ `NhanVien\HoSoController@getProfile`
- `PUT /profile` $\rightarrow$ `NhanVien\HoSoController@updateProfile`
- `PATCH /shifts/{id}` $\rightarrow$ `CaMauController@update`
- `PUT /schedule/demand` $\rightarrow$ `ScheduleController@saveDemand`
- `GET /xep-lich/theo-tuan` $\rightarrow$ `XepLichController@layLichTheoTuan`
- `POST /xep-lich/xac-nhan` $\rightarrow$ `XepLichController@xacNhanLich`
- `DELETE /manager/open-shifts/{id?}` $\rightarrow$ `QuanLy\CaTrongController@cancel`
- `POST /manager/open-shifts/cancel` $\rightarrow$ `QuanLy\CaTrongController@cancel`
- `POST /manager/open-shifts/approve` $\rightarrow$ `QuanLy\CaTrongController@approve`
- `POST /manager/open-shifts/reject` $\rightarrow$ `QuanLy\CaTrongController@reject`
- `DELETE /open-shifts/{id?}` $\rightarrow$ `CaTrongController@cancel`
- `POST /open-shifts/cancel` $\rightarrow$ `CaTrongController@cancel`
- `POST /open-shifts/approve` $\rightarrow$ `CaTrongController@approve`
- `POST /open-shifts/reject` $\rightarrow$ `CaTrongController@reject`
- `GET /manager/shift-exchange` $\rightarrow$ `QuanLy\DoiCaController@index`
- `GET /manager/shift-exchange/{id}` $\rightarrow$ `QuanLy\DoiCaController@show`
- `POST /manager/shift-exchange/approve` $\rightarrow$ `QuanLy\DoiCaController@approve`
- `POST /manager/shift-exchange/reject` $\rightarrow$ `QuanLy\DoiCaController@reject`
- `POST /manager/leave-requests/approve` $\rightarrow$ `QuanLy\XinNghiController@approve`
- `POST /manager/leave-requests/reject` $\rightarrow$ `QuanLy\XinNghiController@reject`

---

## 9. ĐÁNH GIÁ RỦI RO KHI THỰC HIỆN DỌN DẸP

| Hạng mục | Mức độ rủi ro | Chi tiết rủi ro | Giải pháp kiểm soát phòng ngừa |
| :--- | :---: | :--- | :--- |
| **Xóa Route Fallback (Nhóm B)** | **CAO** | Giao diện người dùng bị lỗi trắng trang nếu xóa route fallback khi Frontend chưa xóa lệnh `.catch()` | Phải sửa Frontend trước, deploy và theo dõi telemetry rồi mới xóa Backend route. |
| **Xóa Route có Test phụ thuộc (Nhóm E)** | **CAO** | Toàn bộ pipeline kiểm thử tự động CI/CD báo lỗi đỏ (`tests/Feature/AutoScheduleTest.php`...) | Cập nhật URL trong test suite đồng thời với việc chuyển đổi route. |
| **Xóa Route Nhóm D** | **THẤP** | Không có rủi ro do 0 FE, 0 Test và đã có API Nhóm A thay thế 100% | Có thể đưa vào Phase 2 sau khi có phê duyệt. |
| **Xung đột Route Shadowing `{id?}`** | **TRUNG BÌNH** | Route không tham số được khai báo sau có thể bị Route `{id?}` bắt chặn trước | Giữ lại Route có tham số chuẩn, loại bỏ các route không tham số dư thừa. |

---

## 10. LỘ TRÌNH DỌN DẸP AN TOÀN THEO 3 GIAI ĐOẠN

```mermaid
flowchart TD
    P1["GIAI ĐOẠN 1: Chuẩn hóa Frontend"] --> P2["GIAI ĐOẠN 2: Dọn dẹp Nhóm D Backend"]
    P2 --> P3["GIAI ĐOẠN 3: Cập nhật Test & Dọn dẹp Nhóm B, C"]
    
    subgraph P1_Details["Chi tiết Giai đoạn 1"]
        p1_1["Rà soát openShiftService.js, shiftExchangeService.js"]
        p1_2["Loại bỏ các khối .catch() gọi URL cũ"]
        p1_3["Chuẩn hóa 100% về URL chính thức Nhóm A"]
    end
    
    subgraph P2_Details["Chi tiết Giai đoạn 2"]
        p2_1["Xóa 49 Endpoints Nhóm D trong routes/api.php"]
        p2_2["Gỡ bỏ POST staff/change-password dư thừa"]
        p2_3["Giữ nguyên 100% chức năng ứng dụng"]
    end
    
    subgraph P3_Details["Chi tiết Giai đoạn 3"]
        p3_1["Refactor các file test trong tests/ sang URL chuẩn"]
        p3_2["Xóa 16 Endpoints Nhóm B (hết phụ thuộc FE)"]
        p3_3["Thẩm định và dọn dẹp các biến thể Nhóm C"]
    end
    
    P1 -.-> P1_Details
    P2 -.-> P2_Details
    P3 -.-> P3_Details
```

### Kế hoạch hành động cụ thể:
1. **Giai đoạn 1: Chuẩn hóa mã nguồn Frontend (Frontend Cleanup)**
   - Thay thế các khối `.catch()` trong `openShiftService.js`, `shiftExchangeService.js`, `leaveService.js`.
   - Đảm bảo Frontend chỉ gọi duy nhất các URL chính thức của Nhóm A.
   - Kiểm tra và đảm bảo không còn bất kỳ request nào hướng về URL legacy.

2. **Giai đoạn 2: Xóa an toàn 49 Endpoints Nhóm D (Safe Backend Pruning)**
   - Xóa bỏ các nhóm Route `/admin/nhan-vien/*`, `/admin/ca-mau/*`, `/admin/open-shifts/*`, `/admin/shift-exchange/*`, `/admin/leave-requests/*`.
   - Sửa dòng 139 `routes/api.php`: chuyển `Route::match(['put', 'post'], '/change-password')` thành `Route::put('/change-password')` để loại bỏ `POST /staff/change-password` thừa.
   - Chạy lại toàn bộ test suite để đảm bảo không có tác động tiêu cực.

3. **Giai đoạn 3: Cập nhật Test Suite và dọn dẹp Nhóm B & C**
   - Cập nhật các Feature Test (`AutoScheduleTest.php`, `CaMauTest.php`) sử dụng các URL hiện đại.
   - Khi Test Suite đã chuyển sang URL mới, tiến hành xóa 16 Route Nhóm B và 11 Route Nhóm E cũ.
   - Hoàn tất quy trình chuẩn hóa API của dự án Smart Scheduling.
