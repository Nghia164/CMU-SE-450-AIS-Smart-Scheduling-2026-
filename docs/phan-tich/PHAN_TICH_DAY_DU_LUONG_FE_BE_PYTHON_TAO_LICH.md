# BÁO CÁO TRUY VẾT & PHÂN TÍCH TOÀN DIỆN LUỒNG HOẠT ĐỘNG
# CHỨC NĂNG TẠO LỊCH LÀM VIỆC TỰ ĐỘNG (AUTOMATED STAFF SCHEDULING)
## FRONTEND (REACT) ↔ BACKEND (LARAVEL) ↔ SCHEDULING ENGINE (PYTHON OR-TOOLS)

> **Dự án Capstone:** Smart Scheduling – Website for Automated Staff Scheduling and Shift Assignment  
> **Tài liệu phục vụ:** Báo cáo kỹ thuật, Phục vụ Demo & Bảo vệ Khóa luận trước Hội đồng Giảng viên  
> **Chế độ kiểm tra:** READ-ONLY (Dựa trên 100% mã nguồn thực tế, có đối chiếu số dòng code)  

---

## MỤC LỤC TỔNG QUAN

1. [Tổng Quan Chức Năng Tạo Lịch Tự Động](#1-tổng-quan-chức-năng-tạo-lịch-tự-động)
2. [Cấu Trúc Tệp Frontend Liên Quan](#2-cấu-trúc-tệp-frontend-liên-quan)
3. [Luồng Manager Thao Tác Trên Giao Diện (User Interaction Flow)](#3-luồng-manager-thao-tác-trên-giao-diện-user-interaction-flow)
4. [Luồng Frontend Gọi API (Client-to-Server Flow)](#4-luồng-frontend-gọi-api-client-to-server-flow)
5. [Luồng API Đến Laravel Backend (Routing & Controller Flow)](#5-luồng-api-đến-laravel-backend-routing--controller-flow)
6. [Luồng Backend Truy Vấn Cơ Sở Dữ Liệu MySQL](#6-luồng-backend-truy-vấn-cơ-sở-dữ-liệu-mysql)
7. [Luồng Laravel Gọi Python Scheduling Engine (Dual-Execution Architecture)](#7-luồng-laravel-gọi-python-scheduling-engine-dual-execution-architecture)
8. [Luồng Thuật Toán Python & Google OR-Tools CP-SAT](#8-luồng-thuật-toán-python--google-or-tools-cp-sat)
9. [Luồng Lưu Kết Quả Vào Database & Chi Tiết Bảng Phân Công Ca](#9-luồng-lưu-kết-quả-vào-database--chi-tiết-bảng-phân-công-ca)
10. [Luồng Backend Trả Response JSON Cho Frontend](#10-luồng-backend-trả-response-json-cho-frontend)
11. [Luồng Frontend Nhận Response & Render Ma Trận Lịch](#11-luồng-frontend-nhận-response--render-ma-trận-lịch)
12. [Luồng Quản Lý Phê Duyệt & Công Bố Lịch Chính Thức](#12-luồng-quản-lý-phê-duyệt--công-bố-lịch-chính-thức)
13. [Bảng Đối Chiếu Tổng Thể Frontend – Backend – Database](#13-bảng-đối-chiếu-tổng-thể-frontend--backend--database)
14. [Sơ Đồ Sequence Diagram Hai Chiều Hoàn Chỉnh](#14-sơ-đồ-sequence-diagram-hai-chiều-hoàn-chỉnh)
15. [Kịch Bản Demo Chi Tiết Từng Bước Trước Giảng Viên](#15-kịch-bản-demo-chi-tiết-từng-bước-trước-giảng-viên)
16. [Danh Mục File Mã Nguồn Cần Mở Trong IDE Khi Thuyết Trình](#16-danh-mục-file-mã-nguồn-cần-mở-trong-ide-khi-thuyết-trình)

---

## 1. TỔNG QUAN CHỨC NĂNG TẠO LỊCH TỰ ĐỘNG

Chức năng **Tạo lịch làm việc tự động (Automated Staff Scheduling)** giải quyết bài toán tối ưu hóa tổ hợp phân công nhân sự (Shift Assignment Problem - SAP) thuộc lớp bài toán NP-hard.

Quy trình giải quyết của hệ thống:
1. **Thu thập dữ liệu đầu vào:** Nhu cầu định biên từng ca, danh sách nhân viên hoạt động, vai trò chuyên môn, đăng ký khả dụng (lịch rảnh/bận), đơn xin nghỉ phép đã duyệt và 11 ràng buộc hệ thống.
2. **Khởi tạo bài toán quy hoạch thỏa mãn ràng buộc (CP-SAT):** Xây dựng không gian biến quyết định, ràng buộc cứng (bắt buộc) và ràng buộc mềm (tối ưu hóa).
3. **Giải bài toán đa luồng:** Google OR-Tools CP-SAT tìm ra phương án tối ưu trong vòng 0.2 - 0.5 giây.
4. **Lưu trữ bản nháp (DRAFT):** Ghi dữ liệu vào MySQL qua Database Transaction với trạng thái chưa phát hành.
5. **Đồng bộ giao diện ma trận 21 ca:** Hiển thị trực quan mức độ đủ/thiếu nhân sự để Quản lý kiểm tra và duyệt lịch chính thức (`CONFIRMED`).

---

## 2. CẤU TRÚC TỆP FRONTEND LIÊN QUAN

Dưới đây là các tệp mã nguồn Frontend thực sự tham gia vào chức năng Tạo lịch tự động:

| Thành phần | Đường dẫn tệp mã nguồn | Vai trò kỹ thuật |
| :--- | :--- | :--- |
| **Page chính** | [`smart-scheduling/src/pages/manager/schedule/SchedulePage.jsx`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/smart-scheduling/src/pages/manager/schedule/SchedulePage.jsx) | Trang quản lý chính, gom cụm 3 card tính năng (Ràng buộc, Nhu cầu, Ma trận kết quả) và các modal điều khiển. |
| **Custom Hook** | [`smart-scheduling/src/pages/manager/schedule/hooks/useScheduleManagement.js`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/smart-scheduling/src/pages/manager/schedule/hooks/useScheduleManagement.js) | Chứa toàn bộ state quản lý tuần, ràng buộc, nhu cầu nhân sự, ma trận phân công, cờ loading và hàm `handleRunORTools`. |
| **Nút bấm & Modal Tạo lịch** | [`smart-scheduling/src/pages/manager/schedule/components/AutoGenerateModal.jsx`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/smart-scheduling/src/pages/manager/schedule/components/AutoGenerateModal.jsx) | Modal xác nhận thông số trước khi chạy giải thuật (hiển thị số nhân viên, số ca, số ràng buộc, cờ loading, thông báo kết quả). |
| **Card Nhu cầu** | [`smart-scheduling/src/pages/manager/schedule/components/ShiftDemandCard.jsx`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/smart-scheduling/src/pages/manager/schedule/components/ShiftDemandCard.jsx) | Bảng điều chỉnh số lượng nhân sự theo ca (Sáng, Chiều, Tối) và vai trò (Phục vụ, Pha chế, Thu ngân), nút Lưu nhu cầu. |
| **Card Ràng buộc** | [`smart-scheduling/src/pages/manager/schedule/components/ScheduleConstraintsCard.jsx`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/smart-scheduling/src/pages/manager/schedule/components/ScheduleConstraintsCard.jsx) | Danh sách 11 ràng buộc hệ thống, cho phép Quản lý bật/tắt hoặc điều chỉnh ngưỡng giá trị. |
| **Card Ma trận kết quả** | [`smart-scheduling/src/pages/manager/schedule/components/ScheduleMatrixCard.jsx`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/smart-scheduling/src/pages/manager/schedule/components/ScheduleMatrixCard.jsx) | Hiển thị ma trận 21 ô ca làm việc (3 ca × 7 ngày) với tỷ lệ `assigned/required`, cảnh báo ca thiếu người. |
| **Modal Phê duyệt** | [`smart-scheduling/src/pages/manager/schedule/components/ConfirmScheduleModal.jsx`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/smart-scheduling/src/pages/manager/schedule/components/ConfirmScheduleModal.jsx) | Hộp thoại xác nhận phê duyệt và ban hành lịch tuần chính thức (`CONFIRMED`). |
| **Service API** | [`smart-scheduling/src/services/scheduleService.js`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/smart-scheduling/src/services/scheduleService.js) | Chứa các hàm giao tiếp HTTP API: `generateScheduleORTools`, `getWeeklySchedule`, `confirmWeeklySchedule`... |
| **HTTP Client** | [`smart-scheduling/src/services/httpClient.js`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/smart-scheduling/src/services/httpClient.js) | Cấu hình Axios instance, tự động gắn Header `Authorization: Bearer <token>`, xử lý lỗi 401 hết hạn phiên. |

---

## 3. LUỒNG MANAGER THAO TÁC TRÊN GIAO DIỆN (USER INTERACTION FLOW)

Trình tự tương tác diễn ra trên màn hình `SchedulePage.jsx`:

1. **Bước 1: Mở giao diện và Chọn tuần làm việc**
   - **Tệp:** `SchedulePage.jsx` (dòng 76–100)
   - Quản lý sử dụng bộ chọn tuần (Nút `ChevronLeft`, `ChevronRight`). Khi nhấn, gọi `handlePrevWeek` hoặc `handleNextWeek` trong `useScheduleManagement.js` (dòng 45–55).
   - Biến `currentWeekMonday` thay đổi (ví dụ: `"2026-11-16"`).
   - Hook kích hoạt `useEffect` (dòng 99–131) tự động gọi `getScheduleInputConfig(currentWeekMonday)` để nạp cấu hình ràng buộc và nhu cầu nhân sự của tuần đó từ Backend.
   - Đồng thời, `useEffect` thứ hai (dòng 211–232) gọi `getWeeklySchedule(currentWeekMonday)` để kiểm tra xem tuần này đã có lịch lưu sẵn trong Database chưa.

2. **Bước 2: Quản lý nhấn nút "Tạo lịch bằng OR-Tools"**
   - **Tệp:** `SchedulePage.jsx` (dòng 130–145)
   - Đoạn mã kích hoạt sự kiện:
     ```jsx
     <Button
       type="button"
       size="md"
       icon={<Cpu size={16} />}
       onClick={() => {
         if (isConfirmedState) {
           alert("Lịch tuần này đã được xác nhận chính thức, không thể tạo lại.");
           return;
         }
         setActiveModal("createSchedule");
       }}
       disabled={isConfirmedState}
     >
       Tạo lịch bằng OR-Tools
     </Button>
     ```
   - **Kiểm tra trạng thái:** Nếu `isConfirmedState === true` (lịch đã công bố chính thức), nút bị vô hiệu hóa hoặc alert cảnh báo.
   - Nếu hợp lệ: Cập nhật state `activeModal = "createSchedule"`.

3. **Bước 3: Mở hộp thoại xác nhận `AutoGenerateModal`**
   - **Tệp:** `AutoGenerateModal.jsx` (dòng 10–100)
   - Component nhận props từ `SchedulePage.jsx` (dòng 211–218):
     ```jsx
     <AutoGenerateModal
       open={activeModal === "createSchedule"}
       isGenerating={isGenerating}
       generationSuccess={generationSuccess}
       constraints={constraints}
       onClose={() => setActiveModal(null)}
       onRun={handleRunORTools}
     />
     ```
   - Hiển thị thông số tổng hợp: Số nhân viên, số ngày (7), số ca (21), số ràng buộc đang bật.

4. **Bước 4: Quản lý nhấn "Bắt đầu tạo lịch"**
   - **Tệp:** `AutoGenerateModal.jsx` (dòng 94–96)
   - Nút bấm gọi hàm prop `onRun` -> thực thi hàm **`handleRunORTools`** trong `useScheduleManagement.js`.

---

## 4. LUỒNG FRONTEND GỌI API (CLIENT-TO-SERVER FLOW)

### 4.1. Hàm điều khiển tại Hook: `handleRunORTools`
- **Tệp:** [`smart-scheduling/src/pages/manager/schedule/hooks/useScheduleManagement.js`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/smart-scheduling/src/pages/manager/schedule/hooks/useScheduleManagement.js) (dòng 389–423)
- **Logic thực thi:**
  ```javascript
  const handleRunORTools = async () => {
    setIsGenerating(true); // Bật hiệu ứng loading spinner trên Modal
    try {
      // 1. Gửi request tạo lịch tự động sang Backend Laravel
      const res = await generateScheduleORTools(currentWeekMonday);
      
      if (res && res.status) {
        // Cập nhật ngay từ ma trận schedules mà Backend trả về
        if (res.schedules && Object.keys(res.schedules).length > 0) {
          setSchedules(res.schedules);
          saveSchedules(res.schedules);
          setIsConfirmedState(false);
        }

        // 2. Gọi lại API GET /schedule/weekly để đồng bộ hoàn toàn với MySQL
        const weeklyRes = await getWeeklySchedule(currentWeekMonday);
        if (weeklyRes && weeklyRes.has_schedule && weeklyRes.schedules) {
          setSchedules(weeklyRes.schedules);
          saveSchedules(weeklyRes.schedules);
          setIsConfirmedState(weeklyRes.trang_thai === "CONFIRMED" || weeklyRes.trang_thai === "APPROVED");
        }

        // Tắt loading và kích hoạt cờ thành công
        setIsGenerating(false);
        setGenerationSuccess(true);
        setTimeout(() => {
          setGenerationSuccess(false);
          setActiveModal(null); // Đóng modal sau 900ms
        }, 900);
      } else {
        throw new Error(res?.message || "Không thể tạo lịch");
      }
    } catch (err) {
      console.warn("Lỗi gọi Python OR-Tools solver qua Laravel:", err);
      alert(err.response?.data?.message || err.message || "Lỗi tạo lịch tự động");
      setIsGenerating(false);
      setGenerationSuccess(false);
    }
  };
  ```

### 4.2. Tầng dịch vụ mạng: `scheduleService.js`
- **Tệp:** [`smart-scheduling/src/services/scheduleService.js`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/smart-scheduling/src/services/scheduleService.js) (dòng 83–86)
- **Hàm:**
  ```javascript
  export async function generateScheduleORTools(weekMonday) {
    const res = await httpClient.post("/schedule/auto-generate", { weekMonday });
    return res.data;
  }
  ```

### 4.3. Cấu hình HTTP Client & Interceptor: `httpClient.js`
- **Tệp:** [`smart-scheduling/src/services/httpClient.js`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/smart-scheduling/src/services/httpClient.js) (dòng 1–38)
- **Cơ chế:**
  - `baseURL`: `http://localhost:8000/api` (lấy từ biến môi trường `VITE_API_URL`).
  - **Request Interceptor:** Tự động đọc JWT Token từ `sessionStorage.getItem("token")` hoặc `localStorage.getItem("token")`, gắn vào Request Header:
    ```http
    Authorization: Bearer <sanctum_plain_text_token>
    Content-Type: application/json
    Accept: application/json
    ```
  - **Request Body gửi đi:**
    ```json
    {
      "weekMonday": "2026-11-16"
    }
    ```

---

## 5. LUỒNG API ĐẾN LARAVEL BACKEND (ROUTING & CONTROLLER FLOW)

### 5.1. Khai báo Route tại `routes/api.php`
- **Tệp:** [`Be_tao_lich/routes/api.php`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/Be_tao_lich/routes/api.php) (dòng 180–186)
- **Route:**
  ```php
  Route::middleware(['auth:sanctum', 'must_change_password', 'role:MANAGER'])->group(function () {
      Route::post('/schedule/auto-generate', [XepLichController::class, 'taoLichTuDong']);
      Route::post('/xep-lich/tao-tu-dong', [XepLichController::class, 'taoLichTuDong']);
  });
  ```
- **Lớp phòng thủ Middleware:**
  1. `auth:sanctum`: Xác thực tính hợp lệ của Token, định danh người dùng đăng nhập (`$request->user()`).
  2. `must_change_password`: Đảm bảo tài khoản đã hoàn thành đổi mật khẩu khởi tạo lần đầu.
  3. `role:MANAGER`: Kiểm tra trường `tai_khoans.vai_tro == 'MANAGER'`. Nếu là `STAFF`, trả về lỗi HTTP 403 Forbidden.

### 5.2. Controller tiếp nhận: `XepLichController.php`
- **Tệp:** [`Be_tao_lich/app/Http/Controllers/XepLichController.php`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/Be_tao_lich/app/Http/Controllers/XepLichController.php)
- **Hàm tiếp nhận:** `taoLichTuDong(Request $request)` (dòng 246–544).
- **Chuẩn hóa tham số tuần:**
  ```php
  $weekMonday = $request->input('weekMonday') ?? $request->input('week_monday');
  if (!$weekMonday || !strtotime($weekMonday)) {
      $weekMonday = Carbon::now()->startOfWeek(Carbon::MONDAY)->format('Y-m-d');
  }
  $mon = Carbon::parse($weekMonday);
  $sun = $mon->copy()->addDays(6);
  $monDate = $mon->format('Y-m-d');
  $sunDate = $sun->format('Y-m-d');
  ```
- **Kiểm tra chống ghi đè lịch đã xác nhận (Pre-validation 1):**
  ```php
  $confirmedSchedule = LichLamViec::where('tu_ngay', '<=', $monDate)
      ->where('den_ngay', '>=', $sunDate)
      ->whereIn('trang_thai', ['CONFIRMED', 'PUBLISHED', 'DA_XAC_NHAN'])
      ->first();

  if ($confirmedSchedule) {
      return response()->json([
          'status'  => false,
          'message' => 'Lịch tuần này đã được xác nhận chính thức, không thể tạo lại.',
      ], 400);
  }
  ```

---

## 6. LUỒNG BACKEND TRUY VẤN CƠ SỞ DỮ LIỆU MYSQL

Hàm `layDuLieuXepLich(string $weekMonday): array` (dòng 26–190 trong `XepLichController.php`) thực hiện trích xuất toàn bộ dữ liệu từ 7 bảng Database:

### Bảng 1: Bảng ca mẫu `ca_maus` (Model `CaMau`)
- **Query:** `CaMau::where('trang_thai', 'ACTIVE')->orderBy('gio_bat_dau', 'asc')->get()` (dòng 34–59).
- **Mục đích:** Tính độ dài ca (`duration_hours`), mã ca (`morning`, `afternoon`, `evening`), giờ bắt đầu và kết thúc để kiểm tra giao ca.

### Bảng 2: Bảng vai trò chuyên môn `role_tags` (Model `RoleTag`)
- **Query:** `RoleTag::where('trang_thai', 'ACTIVE')->whereNotIn('ten_role', ['Quản lý', 'Manager'])->get()` (dòng 62–70).
- **Mục đích:** Lấy danh mục vai trò nghiệp vụ (Phục vụ, Pha chế, Thu ngân) để khớp đúng kỹ năng nhân viên.

### Bảng 3: Bảng nhân viên `nhan_viens` kết hợp `tai_khoans`
- **Query:** (dòng 73–91)
  ```php
  NhanVien::select('nhan_viens.*')
      ->join('tai_khoans', 'nhan_viens.tai_khoan_id', '=', 'tai_khoans.tai_khoan_id')
      ->where('tai_khoans.vai_tro', 'STAFF')
      ->where('nhan_viens.trang_thai', 'ACTIVE')
      ->get();
  ```
- **Mục đích:** Tập hợp danh sách các nhân viên STAFF đang hoạt động, mã nhân viên (`NV001`), vai trò chính (`role_tag_id`) và giới hạn giờ tuần (`max_hours_week = 40.0`).

### Bảng 4: Bảng định biên nhu cầu `nhu_cau_cas` (Model `NhuCauCa`)
- **Query:** `NhuCauCa::whereBetween('ngay_lam', [$monDate, $sunDate])->get()` (dòng 94–112).
- **Mục đích:** Xác định số lượng nhân sự cần thiết cho từng ca làm việc, từng ngày trong tuần và từng vai trò. Nếu tuần chưa có nhu cầu, hệ thống tự động gọi `ScheduleController::getInputConfig` để lấy cấu hình định biên.

### Bảng 5: Bảng đăng ký khả dụng `tuan_dang_kys` và `dang_ky_ca_kha_dungs`
- **Query:** (dòng 115–135)
  - Lấy tuần đăng ký: `TuanDangKy::where('tu_ngay', $weekMonday)->pluck('tuan_dang_ky_id', 'nhan_vien_id')`.
  - Lấy chi tiết slot: `DangKyCaKhaDung::whereIn('tuan_dang_ky_id', ...)->get()`.
- **Mục đích:** Xác định ca nào nhân viên đăng ký **Rảnh (`AVAILABLE`)** để ưu tiên thưởng điểm, ca nào đăng ký **Bận (`BUSY`)** để cấm phân công.

### Bảng 6: Bảng đơn xin nghỉ phép `yeu_cau_nghis` (Model `YeuCauNghi`)
- **Query:** `YeuCauNghi::whereIn('trang_thai', ['APPROVED', 'DA_DUYET'])->where('tu_ngay', '<=', $sunDate)->where('den_ngay', '>=', $monDate)->get()` (dòng 138–154).
- **Mục đích:** Quét tất cả các ngày nghỉ phép đã được Quản lý duyệt để loại trừ nhân viên khỏi danh sách xếp ca trong các ngày đó.

### Bảng 7: Bảng ràng buộc cấu hình `rang_buoc` (Model `RangBuoc`)
- **Query:** `RangBuoc::where('ma_rang_buoc', '!=', 'GENERAL_SETTINGS')->where('ma_rang_buoc', 'not like', 'WEEKLY_DEMAND_%')->get()` (dòng 157–174).
- **Mục đích:** Nạp trạng thái bật/tắt (`enabled`) và giá trị ngưỡng (`value`) của 11 ràng buộc (ví dụ: `MIN_REST_HOURS = 12`, `MAX_SHIFTS_PER_DAY = 1`, `MAX_HOURS_PER_WEEK = 40`...).

---

## 7. LUỒNG LARAVEL GỌI PYTHON SCHEDULING ENGINE (DUAL-EXECUTION ARCHITECTURE)

Hàm `goiPythonSolver(array $payload)` trong `XepLichController.php` (dòng 195–240) áp dụng chiến lược gọi kép:

```mermaid
flowchart TD
    A["Laravel chuẩn bị Payload JSON (DuLieuDauVao)"] --> B{"1. Gọi HTTP POST tới FastAPI Service\nURL: http://127.0.0.1:8001/api/v1/xep-lich\n(ConnectTimeout: 3s, Timeout: 30s)"}
    B -->|HTTP 200 Thành công| C["Nhận JSON KetQuaXepLich"]
    B -->|Mất kết nối / Service chưa bật / Lỗi mạng| D["2. Tự động chuyển sang CLI Fallback\nChạy Symfony Process: python main.py --solve"]
    D --> E["Truyền JSON qua stdin pipe\nĐọc JSON qua stdout pipe"]
    E -->|Process thành công| C
    E -->|Process lỗi| F["Throw Exception kèm thông báo lỗi"]
```

### Tại sao cần cơ chế CLI Fallback?
Trên môi trường Windows/XAMPP, khi chạy tiến trình nền thông qua PHP, việc kết nối mạng nội bộ giữa các process thỉnh thoảng gặp lỗi Winsock `[WinError 10106]`. Khi chạy với cờ `--solve`, file `main.py` (dòng 10–33) thực thi trực tiếp qua `sys.stdin`/`sys.stdout` mà **hoàn toàn không import FastAPI hay AnyIO/asyncio**, giúp giải thuật toán ổn định 100% trong mọi điều kiện.

---

## 8. LUỒNG THUẬT TOÁN PYTHON & GOOGLE OR-TOOLS CP-SAT

### 8.1. Cấu trúc mô hình tại `mo_hinh_xep_lich.py`
- **Tệp:** [`scheduling-service/bo_may_xep_lich/mo_hinh_xep_lich.py`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/scheduling-service/bo_may_xep_lich/mo_hinh_xep_lich.py)
- **Biến quyết định:**
  - $x\_role[e, d, s, r] \in \{0, 1\}$: Nhân viên $e$ làm ca $s$ ngày $d$ với vai trò $r$.
  - $x\_shift[e, d, s] \in \{0, 1\}$: Nhân viên $e$ có làm ca $s$ ngày $d$ không.
  - $w[e, d] \in \{0, 1\}$: Ngày $d$ nhân viên $e$ có đi làm không.
  - $slack[d, s, r] \ge 0$: Số lượng nhân sự bị thiếu so với định biên nhu cầu.

### 8.2. Hệ thống Ràng buộc Cứng (Hard Constraints)
1. **Đáp ứng định biên có biến bù (Slack):** $\sum_{e} x\_role + slack = \text{RequiredCount}$ (dòng 161).
2. **Đúng vai trò chuyên môn (`MATCH_ROLE_TAG`):** Nhân viên khác vai trò cưỡng chế $x\_role = 0$ (dòng 155–156).
3. **Không xếp ngày nghỉ phép đã duyệt (`NO_SHIFT_ON_APPROVED_LEAVE`):** $w[e, d] = 0$ (dòng 193).
4. **Không xếp khi nhân viên báo BẬN (`BUSY`):** $x\_shift[e, d, s] = 0$ (dòng 201).
5. **Không xếp trùng ca (`NO_OVERLAP`):** $x\_shift[e, d, s_1] + x\_shift[e, d, s_2] \le 1$ nếu 2 ca giao giờ (dòng 229–231).
6. **Số ca tối đa trong ngày (`MAX_SHIFTS_PER_DAY`):** $\sum_{s} x\_shift \le 1$ (dòng 238).
7. **Số giờ tối đa trong ngày (`MAX_HOURS_PER_DAY`):** $\sum (x\_shift \times \text{Duration}) \le 8$ giờ (dòng 248).
8. **Nghỉ giữa 2 ca liên tiếp $\ge 12$h (`MIN_REST_HOURS`):** Cấm ghép cặp ca vi phạm (dòng 280–282).
9. **Không xếp ca tối rồi ca sáng hôm sau (`NO_NIGHT_TO_MORNING`):** Cấm cặp ca tối $d$ và ca sáng $d+1$ (dòng 280–282).
10. **Không làm việc quá 6 ngày liên tiếp (`MAX_CONSECUTIVE_DAYS`):** $\sum_{i=0}^{6} w[e, d+i] \le 6$ (dòng 293).
11. **Giới hạn số giờ làm việc tối đa mỗi tuần (`MAX_HOURS_PER_WEEK`):** $\sum_{d,s} (x\_shift \times \text{Duration}) \le 40$ giờ (dòng 325).

### 8.3. Hệ thống Ràng buộc Mềm & Hàm Mục Tiêu (Soft Constraints & Objective)
- **Ưu tiên ca nhân viên báo rảnh (`PREFER_STAFF_AVAILABILITY`):** Cộng thưởng 100 điểm cho mỗi ca gán đúng nguyện vọng (dòng 205).
- **Phân bổ công bằng theo vai trò (`FAIR_WORKING_HOURS`):** Phạt chênh lệch số ca giữa các nhân viên trong cùng vai trò, phạt lệch giờ trung bình, phạt 5000 điểm nếu có nhân viên bị 0 ca (dòng 350–400).
- **Chia đều ca cuối tuần (`BALANCE_WEEKEND_SHIFTS`):** Phạt lệch số ca Thứ 7 & Chủ nhật (dòng 403–425).
- **Hàm mục tiêu tổng quát (Minimize):**
  $$\min \left( 100.000 \times \sum slack + \sum \text{Phạt Công Bằng} + \sum \text{Phạt Cuối Tuần} - 100 \times \sum \text{Thưởng Lịch Rảnh} \right)$$
  (Dòng 428–436 trong `mo_hinh_xep_lich.py`).

---

## 9. LUỒNG LƯU KẾT QUẢ VÀO DATABASE & CHI TIẾT BẢNG PHÂN CÔNG CA

Sau khi Solver trả về kết quả `KetQuaXepLich` với trạng thái `OPTIMAL` hoặc `FEASIBLE`, Laravel thực hiện lưu trữ trong khối Database Transaction:

```php
// XepLichController.php (dòng 329-387)
DB::beginTransaction();

// 1. Tạo hoặc cập nhật bản ghi LichLamViec
$lich = LichLamViec::where('tu_ngay', $monDate)
    ->where('den_ngay', $sunDate)
    ->where('trang_thai', 'DRAFT')
    ->first();

if ($lich) {
    PhanCongCa::where('lich_id', $lich->lich_id)->delete(); // Xóa phân công cũ của bản nháp
    $lich->update([
        'phien_ban' => $lich->phien_ban + 1, // Tăng số phiên bản
        'updated_at'=> Carbon::now(),
    ]);
} else {
    $lich = LichLamViec::create([
        'tu_ngay'    => $monDate,
        'den_ngay'   => $sunDate,
        'phien_ban'  => 1,
        'trang_thai' => 'DRAFT',
        'tao_boi'    => $managerId,
    ]);
}
```

### Chi tiết các trường trong bảng `phan_cong_cas`

Mỗi phần tử trong mảng `assignments` do Python trả về được ánh xạ thành một dòng trong bảng `phan_cong_cas`:

| Tên cột | Kiểu dữ liệu | Ý nghĩa & Giá trị gán |
| :--- | :--- | :--- |
| **`phan_cong_ca_id`** | `unsignedBigInteger` (Primary Key, Auto Increment) | Định danh duy nhất cho từng suất phân công làm việc. |
| **`lich_id`** | `unsignedBigInteger` (Foreign Key) | Nối tới bảng `lich_lam_viecs`, gom các phân công vào cùng một tuần làm việc. |
| **`nhu_cau_ca_id`** | `unsignedBigInteger` (Foreign Key) | Nối tới bảng `nhu_cau_cas`. Được ánh xạ từ bản đồ `mapNhuCau["{$dateA}_{$shiftId}_{$roleId}"]`, giúp hệ thống biết suất trực này thỏa mãn cho định biên nào. |
| **`nhan_vien_id`** | `unsignedBigInteger` (Foreign Key) | ID của nhân viên được phân công (`$a['employee_id']`). |
| **`ca_mau_id`** | `unsignedBigInteger` (Foreign Key) | ID của ca làm việc (1: Sáng, 2: Chiều, 3: Tối). |
| **`ngay_lam`** | `date` (YYYY-MM-DD) | Ngày làm việc cụ thể của ca đó. |
| **`trang_thai`** | `string(30)` | Giá trị khởi tạo là **`ASSIGNED`** (Đã gán phân công trong bản nháp). |
| **`xac_nhan`** | `boolean` | Giá trị khởi tạo là **`0` (false)**: Ca làm việc chưa được xác nhận chính thức, nhân viên chưa nhìn thấy trên ứng dụng cá nhân. |

```php
// Bulk Insert toàn bộ phân công
PhanCongCa::insert($batchPhanCong);
DB::commit();
```

---

## 10. LUỒNG BACKEND TRẢ RESPONSE JSON CHO FRONTEND

Sau khi commit vào MySQL, `XepLichController.php` (dòng 390–538) tự động xây dựng ma trận 21 ô `schedulesMap` (tương thích trực tiếp với cấu trúc React) và trả về response HTTP 200:

```json
{
  "status": true,
  "solver_status": "OPTIMAL",
  "lich_id": 5,
  "trang_thai": "DRAFT",
  "phien_ban": 2,
  "weekMonday": "2026-11-16",
  "weekSunday": "2026-11-22",
  "assignments_count": 42,
  "assignments": [
    {
      "employee_id": 1,
      "employee_code": "NV001",
      "employee_name": "Nguyễn Văn A",
      "date": "2026-11-16",
      "day_index": 0,
      "shift_id": 1,
      "shift_name": "Ca sáng",
      "role_tag_id": 4,
      "hours": 6.0
    }
  ],
  "schedules": {
    "morning_T2": {
      "key": "morning_T2",
      "shiftId": "morning",
      "dayId": "T2",
      "date": "2026-11-16",
      "required": 6,
      "assigned_count": 6,
      "missing": 0,
      "is_satisfied": true,
      "assigned": [
        { "id": "NV001", "nhan_vien_id": 1, "name": "Nguyễn Văn A", "role": "Phục vụ" }
      ],
      "demand": { "total": 6, "phucVu": 3, "phaChe": 2, "thuNgan": 1 }
    }
  },
  "deficient_shifts": 0,
  "unfilled_demands": [],
  "statistics": {
    "total_employees": 10,
    "total_shifts_demanded": 42,
    "total_assignments": 42,
    "total_unfilled": 0,
    "fulfillment_rate": 100.0
  },
  "message": "Tạo lịch tự động bằng Google OR-Tools thành công (Bản nháp DRAFT: 42 phân công)."
}
```

---

## 11. LUỒNG FRONTEND NHẬN RESPONSE & RENDER MA TRẬN LỊCH

### 11.1. Cập nhật State tại `useScheduleManagement.js`
Tại dòng 393–414 trong `useScheduleManagement.js`:
- **Bước 1 (Immediate UI Update):** Nhận `res.schedules` từ response API và cập nhật trực tiếp vào state:
  ```javascript
  setSchedules(res.schedules);
  saveSchedules(res.schedules);
  setIsConfirmedState(false);
  ```
- **Bước 2 (Database Re-sync):** Gọi thêm `getWeeklySchedule(currentWeekMonday)` (`GET /api/schedule/weekly` -> `XepLichController::layLichTheoTuan`) để đảm bảo dữ liệu hiển thị đồng bộ 100% với các trường khóa ngoại trong MySQL.
- **Bước 3 (Visual Feedback):**
  - Tắt cờ `isGenerating = false`.
  - Bật cờ `generationSuccess = true` -> Hộp thoại `AutoGenerateModal` hiển thị biểu tượng xanh `CheckCircle2` thông báo *"Tạo lịch thành công!"*.
  - `setTimeout(..., 900)`: Tự động đóng modal, đưa người dùng trở lại màn hình chính.

### 11.2. Render kết quả trên Component `ScheduleMatrixCard.jsx`
- **Tệp:** [`smart-scheduling/src/pages/manager/schedule/components/ScheduleMatrixCard.jsx`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/smart-scheduling/src/pages/manager/schedule/components/ScheduleMatrixCard.jsx)
- **Hiển thị 21 ô ca làm việc (Dòng 80–110):**
  - Mỗi ô duyệt theo key `${demand.id}_${day.id}` (ví dụ `morning_T2`).
  - Đọc `currentCount = shiftData.assigned?.length || 0` và `targetRequired = shiftData.required`.
  - **Quy tắc màu sắc trực quan:**
    - Nếu `isSatisfied === true` (đủ người): Tô màu xanh lá nhạt `bg-[#EEF9F2] text-emerald-700`.
    - Nếu `isSatisfied === false` (thiếu người): Tô màu đỏ nhạt `bg-[#FDF2F2] text-rose-600`.
  - Hiển thị tỷ lệ số lượng: `currentCount / targetRequired` (ví dụ: `6/6` hoặc `0/6`).
- **Panel cảnh báo ca thiếu (Dòng 133–175):**
  - Nếu có ca chưa đủ người (`deficientShifts.length > 0`), hiển thị khung màu vàng kèm nút **"Tạo ca mở"**, cho phép Quản lý điều hướng sang trang Ca mở (`/manager/open-shifts`) để tìm nhân viên làm thêm giờ hoặc tuyển dụng bổ sung.

---

## 12. LUỒNG QUẢN LÝ PHÊ DUYỆT & CÔNG BỐ LỊCH CHÍNH THỨC

```
[Manager kiểm tra bản nháp trên ma trận]
                 │
                 ▼ Bấm nút "Xác nhận lịch" (SchedulePage.jsx dòng 112)
[ConfirmScheduleModal mở ra]
                 │
                 ▼ Bấm "Xác nhận & Ban hành" (handleConfirmSchedule)
[Gửi HTTP POST /api/schedule/confirm { weekMonday }]
                 │
                 ▼
[XepLichController::xacNhanLich()]
  • Cập nhật lich_lam_viecs.trang_thai = 'CONFIRMED'
  • Cập nhật phan_cong_cas.trang_thai = 'CONFIRMED', xac_nhan = 1
                 │
                 ▼ Phản hồi HTTP 200
[Frontend cập nhật isConfirmedState = true]
  • Khóa nút "Tạo lịch bằng OR-Tools" (disabled)
  • Nút "Xác nhận lịch" đổi thành "Đã xác nhận" (disabled)
                 │
                 ▼ Nhân viên đăng nhập vào app
[LichNhanVienService::getLichCuaToi()]
  • Kiểm tra lich.trang_thai == 'CONFIRMED' -> isPublished = true
  • Nhân viên thấy đầy đủ ca trực cá nhân trên màn hình "Lịch của tôi"
```

- **Tệp Controller xử lý:** `XepLichController.php` (dòng 752–801).
- **Ý nghĩa nghiệp vụ quan trọng:**
  - Khi lịch ở trạng thái `DRAFT`: Nhân viên đăng nhập vào ứng dụng sẽ thấy thông báo *"Lịch tuần này chưa được công bố"*, hoàn toàn không nhìn thấy các ca nháp đang sửa đổi.
  - Khi Quản lý xác nhận `CONFIRMED`: Hệ thống chính thức ban hành, dữ liệu mở ra cho toàn bộ nhân sự theo dõi để chuẩn bị đi làm.

---

## 13. BẢNG ĐỐI CHIẾU TỔNG THỂ FRONTEND – BACKEND – DATABASE

| STT | Nghiệp vụ / Thao tác | Frontend Component & File | Hàm xử lý tại Frontend | URL Endpoint API | Backend Route & Controller | Bảng Database liên quan |
| :---: | :--- | :--- | :--- | :--- | :--- | :--- |
| **1** | Mở trang & Đổi tuần | `SchedulePage.jsx` | `handlePrevWeek`<br>`handleNextWeek` | Không gọi trực tiếp | Quản lý state `currentWeekMonday` tại React Hook | Không |
| **2** | Tải cấu hình đầu vào & ràng buộc | `ScheduleConstraintsCard.jsx` | `getScheduleInputConfig` (`useEffect`) | `GET /api/schedule/input-config` | `ScheduleController@getInputConfig` | `rang_buoc`, `ca_maus`, `role_tags` |
| **3** | Tải & Lưu nhu cầu nhân sự | `ShiftDemandCard.jsx` | `handleSaveDemand` -> `saveScheduleDemand` | `POST /api/schedule/demand` | `ScheduleController@saveDemand` | `rang_buoc`, `nhu_cau_cas` |
| **4** | Tải khả năng làm việc nhân viên | `SchedulePreparationBar.jsx` | `getWeeklyStaffAvailability` | `GET /api/availability/weekly` | `AvailabilityController@getWeeklyStaffAvailability` | `tuan_dang_kys`, `dang_ky_ca_kha_dungs` |
| **5** | Nhấn Bắt đầu tạo lịch | `AutoGenerateModal.jsx` | `handleRunORTools` -> `generateScheduleORTools` | `POST /api/schedule/auto-generate` | `XepLichController@taoLichTuDong` | Đọc 7 bảng -> Gửi Python -> Ghi `lich_lam_viecs`, `phan_cong_cas` |
| **6** | Tải lịch làm việc tuần | `SchedulePage.jsx` | `getWeeklySchedule` | `GET /api/schedule/weekly` | `XepLichController@layLichTheoTuan` | `lich_lam_viecs`, `phan_cong_cas`, `ca_maus`, `nhan_viens` |
| **7** | Hiển thị ma trận kết quả 21 ca | `ScheduleMatrixCard.jsx` | Nhận props `schedules`, duyệt `shiftDemands` | Không gọi API | Render trực tiếp từ state `schedules` của Hook | Không |
| **8** | Xem chi tiết ca làm việc | `ShiftDetailModal.jsx` | `handleCellClick` -> `setActiveModal("shiftDetail")` | Không gọi API | Đọc từ `selectedInfo` trong hook | Không |
| **9** | Chỉnh sửa ca trực thủ công | `EditShiftModal.jsx` | `handleSaveEditShift` | Không gọi API (lưu local draft) | Lưu state tạm `schedules` của bản nháp | Không |
| **10** | Quản lý xác nhận công bố lịch | `ConfirmScheduleModal.jsx` | `handleConfirmSchedule` -> `confirmWeeklySchedule` | `POST /api/schedule/confirm` | `XepLichController@xacNhanLich` | Cập nhật `lich_lam_viecs`, `phan_cong_cas` (`CONFIRMED`) |

---

## 14. SƠ ĐỒ SEQUENCE DIAGRAM HAI CHIỀU HOÀN CHỈNH

```mermaid
sequenceDiagram
    autonumber
    actor Manager as Quản lý (Manager)
    participant Page as SchedulePage.jsx
    participant Hook as useScheduleManagement.js
    participant Service as scheduleService.js (Axios)
    participant Route as routes/api.php
    participant Ctrl as XepLichController.php
    participant DB as MySQL Database
    participant Py as Python Scheduling Service
    participant OR as Google OR-Tools CP-SAT

    %% Giai đoạn 1: Kích hoạt tạo lịch
    Manager->>Page: Nhấn nút "Tạo lịch bằng OR-Tools"
    Page->>Hook: setActiveModal("createSchedule")
    Hook->>Page: Mở AutoGenerateModal
    Manager->>Page: Nhấn "Bắt đầu tạo lịch" (Modal)
    Page->>Hook: Gọi handleRunORTools()
    Hook->>Hook: setIsGenerating(true) [Bật Spinner Loading]
    Hook->>Service: generateScheduleORTools("2026-11-16")

    %% Giai đoạn 2: Laravel tiếp nhận và chuẩn bị dữ liệu
    Service->>Route: POST /api/schedule/auto-generate { weekMonday } [Header Bearer Token]
    Route->>Ctrl: taoLichTuDong($request)
    Ctrl->>DB: Kiểm tra LichLamViec tuần (đã CONFIRMED chưa?)
    DB-->>Ctrl: Trả về trạng thái (Hợp lệ, chưa xác nhận)
    
    Ctrl->>Ctrl: layDuLieuXepLich("2026-11-16")
    Ctrl->>DB: Query CaMau, RoleTag, NhanVien, NhuCauCa, DangKy, NghiPhep, RangBuoc
    DB-->>Ctrl: Dữ liệu thực tế 7 bảng MySQL
    Ctrl->>Ctrl: Đóng gói JSON Payload (DuLieuDauVao)

    %% Giai đoạn 3: Gọi Python Solver
    alt Gọi qua HTTP FastAPI (Port 8001)
        Ctrl->>Py: HTTP POST /api/v1/xep-lich (Payload JSON)
    else Mất kết nối HTTP / Service chưa bật
        Ctrl->>Py: CLI Fallback: python main.py --solve (qua Stdin)
    end

    %% Giai đoạn 4: Thuật toán OR-Tools giải bài toán
    Py->>OR: Khởi tạo biến quyết định x_role, x_shift, w, slack
    Py->>OR: Áp dụng 11 Ràng buộc Cứng (Hard) & Mềm (Soft)
    Py->>OR: Thiết lập Hàm mục tiêu (Minimize Phạt - Thưởng)
    OR->>OR: Solve(model) đa luồng (workers=4)
    OR-->>Py: Kết quả: status=OPTIMAL, ObjectiveValue
    Py-->>Ctrl: Trả về JSON KetQuaXepLich (assignments, unfilled, statistics)

    %% Giai đoạn 5: Lưu kết quả Database Transaction
    Ctrl->>DB: DB::beginTransaction()
    Ctrl->>DB: Update/Create LichLamViec (trang_thai='DRAFT', phien_ban=phien_ban+1)
    Ctrl->>DB: Xóa PhanCongCa cũ của bản nháp
    Ctrl->>DB: Bulk insert PhanCongCa (trang_thai='ASSIGNED', xac_nhan=0)
    Ctrl->>DB: DB::commit()
    Ctrl->>Ctrl: Dựng ma trận 21 ô schedulesMap
    Ctrl-->>Service: HTTP 200 OK (schedules, assignments, statistics)

    %% Giai đoạn 6: Frontend cập nhật giao diện
    Service-->>Hook: Nhận Response JSON
    Hook->>Hook: setSchedules(res.schedules)
    Hook->>Service: Gọi getWeeklySchedule("2026-11-16") [Đồng bộ lại từ DB]
    Service->>Route: GET /api/schedule/weekly
    Route->>Ctrl: layLichTheoTuan()
    Ctrl->>DB: Query PhanCongCa with nhanVien, caMau
    DB-->>Ctrl: Dữ liệu phân công thực tế
    Ctrl-->>Service: Trả về JSON ma trận chuẩn
    Service-->>Hook: weeklyRes.schedules
    Hook->>Hook: setSchedules(weeklyRes.schedules)
    Hook->>Hook: setIsGenerating(false), setGenerationSuccess(true)
    Hook->>Page: Tự động đóng Modal sau 900ms
    Page->>Manager: Render bảng ScheduleMatrixCard (21 ô màu xanh/đỏ)

    %% Giai đoạn 7: Phê duyệt ban hành
    Manager->>Page: Kiểm tra ma trận -> Nhấn "Xác nhận lịch"
    Page->>Hook: handleConfirmSchedule()
    Hook->>Service: confirmWeeklySchedule("2026-11-16")
    Service->>Route: POST /api/schedule/confirm
    Route->>Ctrl: xacNhanLich()
    Ctrl->>DB: Update LichLamViec (trang_thai='CONFIRMED')
    Ctrl->>DB: Update PhanCongCa (trang_thai='CONFIRMED', xac_nhan=1)
    Ctrl-->>Service: HTTP 200 Thành công
    Service-->>Hook: setIsConfirmedState(true)
    Hook-->>Page: Khóa nút Tạo lịch & Xác nhận lịch (disabled)
    Page-->>Manager: Hiển thị trạng thái "Đã xác nhận"
```

---

## 15. KỊCH BẢN DEMO CHI TIẾT TỪNG BƯỚC TRƯỚC GIẢNG VIÊN

Khi demo trước Hội đồng, bạn hãy trình bày theo kịch bản chuẩn nghiệp vụ 10 bước sau:

* **Bước 1: Giới thiệu giao diện lập lịch**
  * *Hành động:* Đứng tại route `/manager/schedule`.
  * *Giải thích:* "Thưa thầy, đây là giao diện Quản lý Tạo lịch tự động (`SchedulePage.jsx`). Hệ thống chia thành 3 khu vực: Bên trái là Ràng buộc quy định (`ScheduleConstraintsCard.jsx`), ở giữa là Bảng thiết lập nhu cầu định biên theo ca (`ShiftDemandCard.jsx`), bên phải là Ma trận kết quả 21 ca (`ScheduleMatrixCard.jsx`)."
* **Bước 2: Chọn tuần làm việc**
  * *Hành động:* Bấm chọn tuần `16/11/2026 – 22/11/2026`.
  * *Code mở chứng minh:* `useScheduleManagement.js` dòng 99, `useEffect` nạp dữ liệu từ API `GET /api/schedule/input-config`.
* **Bước 3: Thiết lập định biên nhân sự**
  * *Hành động:* Tại Card Nhu cầu, chỉnh Ca sáng: Phục vụ=3, Pha chế=2, Thu ngân=1 -> Bấm "Lưu nhu cầu nhân sự".
  * *Code mở chứng minh:* `ShiftDemandCard.jsx` dòng 293 gọi `saveScheduleDemand` ghi vào bảng `nhu_cau_cas`.
* **Bước 4: Kích hoạt các ràng buộc pháp lý**
  * *Hành động:* Kiểm tra các quy tắc đang bật: Nghỉ $\ge 12$h giữa 2 ca, không làm quá 6 ngày liên tiếp, phân bổ công bằng...
  * *Code mở chứng minh:* `ScheduleConstraintsCard.jsx` dòng 50–52 lọc ràng buộc `hard` và `soft`.
* **Bước 5: Bấm nút tạo lịch tự động**
  * *Hành động:* Nhấn nút **"Tạo lịch bằng OR-Tools"** ở thanh tác vụ trên cùng.
  * *Code mở chứng minh:* `SchedulePage.jsx` dòng 130–144 mở `AutoGenerateModal.jsx`.
* **Bước 6: Xác nhận và chạy thuật toán**
  * *Hành động:* Nhấn **"Bắt đầu tạo lịch"** trong Modal.
  * *Hiện tượng giao diện:* Modal xoay spinner, thông báo *"Đang phân bổ tối ưu 10 nhân viên vào 21 ca làm việc theo các ràng buộc đã bật..."*.
  * *Code mở chứng minh:* `useScheduleManagement.js` dòng 389, hàm `handleRunORTools`.
* **Bước 7: Giải thích luồng ngầm Backend & Python**
  * *Giải thích:* "Ngay lúc này, request gửi sang `XepLichController.php` hàm `taoLichTuDong`. Laravel nạp 7 bảng MySQL, truyền JSON sang Python `mo_hinh_xep_lich.py`. Bộ giải Google OR-Tools CP-SAT giải đa luồng trong 0.25 giây, trả về danh sách phân công."
* **Bước 8: Hoàn tất và hiển thị kết quả**
  * *Hiện tượng giao diện:* Modal hiện icon xanh tích v thông báo *"Tạo lịch thành công!"* rồi tự động đóng sau 0.9s. Bảng ma trận 21 ca lập tức sáng màu xanh lá cây `6/6`.
  * *Code mở chứng minh:* `ScheduleMatrixCard.jsx` dòng 80–110 duyệt qua ma trận `schedules` và tô màu `bg-[#EEF9F2]`.
* **Bước 9: Kiểm tra chi tiết từng ca**
  * *Hành động:* Nhấn vào ô `Ca sáng Thứ 2 (16/11)`.
  * *Hiện tượng giao diện:* Modal `ShiftDetailModal.jsx` mở ra, hiển thị danh sách 6 nhân viên được phân công đúng vai trò chuyên môn (3 Phục vụ, 2 Pha chế, 1 Thu ngân).
* **Bước 10: Ban hành lịch chính thức**
  * *Hành động:* Bấm nút **"Xác nhận lịch"** -> Bấm **"Xác nhận & Ban hành"**.
  * *Hiện tượng giao diện:* Nút chuyển thành **"Đã xác nhận"** và bị khóa.
  * *Code mở chứng minh:* `XepLichController.php` dòng 781 cập nhật `trang_thai = 'CONFIRMED'`. Sau bước này, nhân viên đăng nhập vào app mới có thể thấy lịch làm việc của mình thông qua `LichNhanVienController.php`.

---

## 16. DANH MỤC FILE MÃ NGUỒN CẦN MỞ TRONG IDE KHI THUYẾT TRÌNH

Hãy mở sẵn 6 tệp trọng tâm này theo các tab trong VS Code:

1. **Tab 1 (UI Page):**  
   [`smart-scheduling/src/pages/manager/schedule/SchedulePage.jsx`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/smart-scheduling/src/pages/manager/schedule/SchedulePage.jsx)  
   *(Vị trí: Dòng 130–144 nút Tạo lịch, Dòng 211–218 modal AutoGenerateModal)*
2. **Tab 2 (React Hook):**  
   [`smart-scheduling/src/pages/manager/schedule/hooks/useScheduleManagement.js`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/smart-scheduling/src/pages/manager/schedule/hooks/useScheduleManagement.js)  
   *(Vị trí: Dòng 389–423 hàm `handleRunORTools`, Dòng 372–387 hàm `handleConfirmSchedule`)*
3. **Tab 3 (Laravel Controller):**  
   [`Be_tao_lich/app/Http/Controllers/XepLichController.php`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/Be_tao_lich/app/Http/Controllers/XepLichController.php)  
   *(Vị trí: Dòng 26–190 `layDuLieuXepLich`, Dòng 195–240 `goiPythonSolver`, Dòng 246–388 `taoLichTuDong`, Dòng 752–801 `xacNhanLich`)*
4. **Tab 4 (Database Migration):**  
   [`Be_tao_lich/database/migrations/2026_10_13_140548_create_phan_cong_cas_table.php`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/Be_tao_lich/database/migrations/2026_10_13_140548_create_phan_cong_cas_table.php)  
   *(Vị trí: Dòng 14–25 cấu trúc bảng `phan_cong_cas`)*
5. **Tab 5 (Mathematical Formulation):**  
   [`scheduling-service/bo_may_xep_lich/mo_hinh_xep_lich.py`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/scheduling-service/bo_may_xep_lich/mo_hinh_xep_lich.py)  
   *(Vị trí: Dòng 100–132 biến quyết định, Dòng 133–426 hệ thống 11 ràng buộc, Dòng 428–436 hàm mục tiêu)*
6. **Tab 6 (Python Solver Engine):**  
   [`scheduling-service/bo_may_xep_lich/bo_may_xep_lich.py`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/scheduling-service/bo_may_xep_lich/bo_may_xep_lich.py)  
   *(Vị trí: Dòng 87–99 gọi `solver.Solve(model)` đa luồng, Dòng 122–170 trích xuất assignments và unfilled)*

