# BÁO CÁO KIẾN TRÚC & TRUY VẾT TOÀN DIỆN LUỒNG HOẠT ĐỘNG
# CHỨC NĂNG TẠO LỊCH LÀM VIỆC TỰ ĐỘNG (SMART SCHEDULING)

> **Dự án Capstone:** Smart Scheduling – Website for Automated Staff Scheduling and Shift Assignment  
> **Tài liệu phục vụ:** Báo cáo đồ án, Bảo vệ trước Hội đồng Giảng viên & Demo thực tế  
> **Vai trò phân tích:** Senior Software Engineer & System Architect  
> **Trạng thái phân tích:** READ-ONLY (Dựa trên 100% mã nguồn thực tế của React, Laravel và Python OR-Tools)  

---

## MỤC LỤC TỔNG QUAN

1. [Tổng Quan Chức Năng Tạo Lịch Tự Động](#1-tổng-quan-chức-năng-tạo-lịch-tự-động)
2. [Kiến Trúc Hệ Thống & Các Thành Phần Liên Quan](#2-kiến-trúc-hệ-thống--các-thành-phần-liên-quan)
3. [Phân Tích Chi Tiết Luồng Frontend (React 19)](#3-phân-tích-chi-tiết-luồng-frontend-react-19)
4. [Phân Tích Chi Tiết Luồng Backend (Laravel 12)](#4-phân-tích-chi-tiết-luồng-backend-laravel-12)
5. [Dữ Liệu Đầu Vào Của Thuật Toán & Truy Vấn MySQL](#5-dữ-liệu-đầu-vào-của-thuật-toán--truy-vấn-mysql)
6. [Phân Tích Python Scheduling Engine (FastAPI & CLI)](#6-phân-tích-python-scheduling-engine-fastapi--cli)
7. [Cách Google OR-Tools CP-SAT Xử Lý Bài Toán Tối Ưu](#7-cách-google-or-tools-cp-sat-xử-lý-bài-toán-tối-ưu)
8. [Phân Tích Luồng Lưu Lịch Vào Cơ Sở Dữ Liệu & Phê Duyệt](#8-phân-tích-luồng-lưu-lịch-vào-cơ-sở-dữ-liệu--phê-duyệt)
9. [Hệ Thống Sơ Đồ Hoạt Động (Mermaid Diagrams)](#9-hệ-thống-sơ-đồ-hoạt-động-mermaid-diagrams)
10. [Kịch Bản Thực Chiến Demo Trước Giảng Viên](#10-kịch-bản-thực-chiến-demo-trước-giảng-viên)
11. [Bộ 15 Câu Hỏi – Đáp Bảo Vệ Chuyên Sâu](#11-bộ-15-câu-hỏi--đáp-bảo-vệ-chuyên-sâu)
12. [Đánh Giá Điểm Đã Triển Khai vs. Cần Cải Tiến](#12-đánh-giá-điểm-đã-triển-khai-vs-cần-cải-tiến)
13. [Danh Sách Tệp Mã Nguồn Cần Mở Khi Thuyết Trình](#13-danh-sách-tệp-mã-nguồn-cần-mở-khi-thuyết-trình)

---

## 1. TỔNG QUAN CHỨC NĂNG TẠO LỊCH TỰ ĐỘNG

Chức năng **Tạo lịch tự động** (Automated Scheduling) là "trái tim" công nghệ của dự án Smart Scheduling, giải quyết bài toán phân công lao động tối ưu (NSP - Nurse/Staff Scheduling Problem) thuộc lớp bài toán NP-hard trong khoa học máy tính.

Hệ thống cho phép Quản lý (Manager):
1. **Thiết lập định biên nhân sự:** Nhập số lượng nhân sự cần thiết cho từng ca làm việc (Sáng, Chiều, Tối) theo từng vai trò chuyên môn (Phục vụ, Pha chế, Thu ngân) cho 7 ngày trong tuần.
2. **Kích hoạt các ràng buộc pháp lý & nghiệp vụ:** Quản lý 12 quy tắc xếp lịch (Nghỉ tối thiểu 12h giữa 2 ca, không xếp ca tối rồi sáng, số ca/giờ tối đa trong ngày/tuần, phân bổ công bằng, ưu tiên lịch rảnh...).
3. **Khai hỏa bộ giải thuật toán:** Gửi toàn bộ dữ liệu thực tế từ MySQL sang dịch vụ Python chạy **Google OR-Tools CP-SAT** (Constraint Programming - Satisfiability) để tìm phương án phân công tối ưu nhất trong vòng vài giây.
4. **Xem trước và can thiệp thủ công (Draft):** Bản phân công được lưu ở trạng thái bản nháp (`DRAFT`), cho phép Manager xem ma trận 21 ô, chỉnh sửa thêm/bớt nhân sự trước khi chính thức phê duyệt (`CONFIRMED`).

---

## 2. KIẾN TRÚC HỆ THỐNG & CÁC THÀNH PHẦN LIÊN QUAN

Hệ thống được thiết kế theo kiến trúc **3 tầng phân tán (Three-Tier Microservices-ready Architecture)**:

```
+-------------------------------------------------------------------------+
|                        TẦNG 1: FRONTEND (REACT 19)                      |
|  - Quản lý State: useScheduleManagement.js                              |
|  - UI Component: SchedulePage.jsx, AutoGenerateModal.jsx                |
|  - HTTP Client: Axios (scheduleService.js -> httpClient.js)             |
+------------------------------------+------------------------------------+
                                     | JSON (RESTful API via HTTP)
                                     v
+-------------------------------------------------------------------------+
|                    TẦNG 2: BACKEND CONTROLLER (LARAVEL 12)              |
|  - Router: routes/api.php                                               |
|  - Controller: XepLichController.php, ScheduleController.php            |
|  - Models Eloquent: NhanVien, CaMau, NhuCauCa, RangBuoc, LichLamViec... |
|  - Database Engine: MySQL (smart_scheduling)                           |
+------------------------------------+------------------------------------+
                                     | JSON Payload (HTTP POST / CLI Stdin)
                                     v
+-------------------------------------------------------------------------+
|               TẦNG 3: PYTHON SCHEDULING ENGINE (OR-TOOLS)               |
|  - Gateway: FastAPI (port 8001) / CLI Fallback (main.py --solve)        |
|  - Controller: BoMayXepLich (bo_may_xep_lich.py)                        |
|  - Mathematical Formulation: MoHinhXepLich (mo_hinh_xep_lich.py)        |
|  - Solver Engine: Google OR-Tools CP-SAT Solver                         |
+-------------------------------------------------------------------------+
```

---

## 3. PHÂN TÍCH CHI TIẾT LUỒNG FRONTEND (REACT 19)

### 3.1. Điểm xuất phát giao diện
- **Tệp giao diện chính:** [`smart-scheduling/src/pages/manager/schedule/SchedulePage.jsx`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/smart-scheduling/src/pages/manager/schedule/SchedulePage.jsx)
- **Nút bấm kích hoạt:** Nút "Tạo lịch bằng OR-Tools" tại dòng 130–144:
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
- **Hộp thoại xác nhận:** [`smart-scheduling/src/pages/manager/schedule/components/AutoGenerateModal.jsx`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/smart-scheduling/src/pages/manager/schedule/components/AutoGenerateModal.jsx)
  - Khi `activeModal === "createSchedule"`, modal mở ra hiển thị tóm tắt: Số nhân viên, số ngày xếp (7 ngày), số ca làm việc (21 ca), số ràng buộc đang bật.
  - Người dùng bấm nút **"Bắt đầu tạo lịch"** (dòng 94) -> kích hoạt hàm prop `onRun`, tức hàm `handleRunORTools`.

### 3.2. Quản lý trạng thái và hàm xử lý (Custom Hook)
- **Tệp hook:** [`smart-scheduling/src/pages/manager/schedule/hooks/useScheduleManagement.js`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/smart-scheduling/src/pages/manager/schedule/hooks/useScheduleManagement.js)
- **Hàm xử lý:** `handleRunORTools` (dòng 389–423):
  ```javascript
  const handleRunORTools = async () => {
    setIsGenerating(true);
    try {
      const res = await generateScheduleORTools(currentWeekMonday);
      if (res && res.status) {
        if (res.schedules && Object.keys(res.schedules).length > 0) {
          setSchedules(res.schedules);
          saveSchedules(res.schedules);
          setIsConfirmedState(false);
        }

        const weeklyRes = await getWeeklySchedule(currentWeekMonday);
        if (weeklyRes && weeklyRes.has_schedule && weeklyRes.schedules) {
          setSchedules(weeklyRes.schedules);
          saveSchedules(weeklyRes.schedules);
          setIsConfirmedState(weeklyRes.trang_thai === "CONFIRMED" || weeklyRes.trang_thai === "APPROVED");
        }
        setIsGenerating(false);
        setGenerationSuccess(true);
        setTimeout(() => {
          setGenerationSuccess(false);
          setActiveModal(null);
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

### 3.3. Tầng Service & HTTP Client
- **Tệp service:** [`smart-scheduling/src/services/scheduleService.js`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/smart-scheduling/src/services/scheduleService.js)
  - Hàm gọi: `generateScheduleORTools(weekMonday)` (dòng 83–86):
    ```javascript
    export async function generateScheduleORTools(weekMonday) {
      const res = await httpClient.post("/schedule/auto-generate", { weekMonday });
      return res.data;
    }
    ```
- **Tham số gửi đi:** Body dạng JSON: `{ "weekMonday": "2026-11-16" }`.
- **Cơ chế phản hồi trực quan:**
  - `isGenerating = true`: Modal hiển thị icon xoay spinner (`Loader2`) với dòng thông báo *"Đang giải thuật toán xếp lịch tự động..."*. Nút tạo lịch bị vô hiệu hóa để tránh bấm lặp (Debounce/Double-submit protection).
  - `generationSuccess = true`: Hiển thị icon xanh `CheckCircle2` thông báo *"Tạo lịch thành công!"* trong 900ms rồi tự động đóng modal.
  - Lỗi (`catch`): Alert thông báo lỗi từ server (ví dụ `INFEASIBLE` hoặc thiếu nhân viên), tắt spinner và giữ nguyên giao diện để người dùng điều chỉnh.

---

## 4. PHÂN TÍCH CHI TIẾT LUỒNG BACKEND (LARAVEL 12)

### 4.1. Khai báo Route
- **Tệp định tuyến:** [`Be_tao_lich/routes/api.php`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/Be_tao_lich/routes/api.php)
- **Đoạn mã định tuyến (Dòng 181–186):**
  ```php
  Route::middleware(['auth:sanctum', 'must_change_password', 'role:MANAGER'])->group(function () {
      Route::post('/schedule/auto-generate', [XepLichController::class, 'taoLichTuDong']);
      Route::post('/xep-lich/tao-tu-dong', [XepLichController::class, 'taoLichTuDong']);
      Route::get('/schedule/weekly', [XepLichController::class, 'layLichTheoTuan']);
      Route::post('/schedule/confirm', [XepLichController::class, 'xacNhanLich']);
  });
  ```
- **Middleware bảo vệ:**
  1. `auth:sanctum`: Bắt buộc người dùng phải có Bearer Token hợp lệ.
  2. `must_change_password`: Tài khoản không ở trạng thái bắt buộc đổi mật khẩu lần đầu.
  3. `role:MANAGER`: Chỉ tài khoản Quản lý mới có quyền yêu cầu tạo lịch tự động.

### 4.2. Controller điều phối chính: `XepLichController.php`
- **Vị trí tệp:** [`Be_tao_lich/app/Http/Controllers/XepLichController.php`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/Be_tao_lich/app/Http/Controllers/XepLichController.php)
- **Phương thức xử lý:** `taoLichTuDong(Request $request)` (dòng 246–544).

#### Các bước kiểm tra tính hợp lệ trước khi giải (Pre-validation):
1. **Kiểm tra trạng thái tuần:** Nếu tuần đã có bản ghi `LichLamViec` với trạng thái `CONFIRMED`, `PUBLISHED` hoặc `DA_XAC_NHAN`, hệ thống chặn lại với HTTP 400: *"Lịch tuần này đã được xác nhận chính thức, không thể tạo lại."* (dòng 259–269).
2. **Kiểm tra danh sách nhân viên:** `$duLieuDauVao['employees']` không được rỗng (phải có nhân viên `role: STAFF` đang hoạt động) (dòng 275–280).
3. **Kiểm tra ca mẫu:** `$duLieuDauVao['shifts']` không được rỗng (dòng 282–287).
4. **Kiểm tra nhu cầu nhân sự:** `$duLieuDauVao['demands']` phải tồn tại trong bảng `nhu_cau_cas` (dòng 289–294).
5. **Kiểm tra đăng ký khả dụng:** `$duLieuDauVao['availabilities']` phải có dữ liệu nhân viên nộp lịch rảnh/bận trong `tuan_dang_kys` (dòng 296–301).

---

## 5. DỮ LIỆU ĐẦU VÀO CỦA THUẬT TOÁN & TRUY VẤN MYSQL

Phương thức `layDuLieuXepLich(string $weekMonday): array` (dòng 26–190 trong `XepLichController.php`) thực hiện truy vấn và chuẩn hóa dữ liệu từ 7 bảng Database:

| Nhóm dữ liệu | Bảng Database | Model Eloquent | Các trường dữ liệu được truy vấn | Mục đích sử dụng trong thuật toán |
| :--- | :--- | :--- | :--- | :--- |
| **1. Ca làm việc mẫu** | `ca_maus` | `CaMau` | `ca_mau_id`, `ten_ca`, `gio_bat_dau`, `gio_ket_thuc`, `trang_thai` | Xác định độ dài ca (duration_hours), tính giao ca, kiểm tra trùng giờ (no_overlap) và vi phạm nghỉ đêm–sáng sớm. |
| **2. Danh mục vai trò** | `role_tags` | `RoleTag` | `role_tag_id`, `ten_role`, `trang_thai` | Phân loại vai trò chuyên môn (Phục vụ, Pha chế, Thu ngân) để gán đúng người đúng việc. |
| **3. Nhân viên hoạt động** | `nhan_viens`<br>JOIN `tai_khoans` | `NhanVien`<br>`TaiKhoan` | `nhan_vien_id`, `ho_ten`, `role_tag_id`, `loai_hop_dong`, `tai_khoans.vai_tro` | Tập hợp các ứng viên phân công; lọc chỉ lấy nhân viên có `vai_tro = 'STAFF'` và `trang_thai = 'ACTIVE'`. |
| **4. Định biên nhu cầu** | `nhu_cau_cas` | `NhuCauCa` | `ngay_lam`, `ca_mau_id`, `role_tag_id`, `so_luong_can` | Mục tiêu nhân sự cần đạt được cho mỗi ca trong tuần. Gán biến bù `slack` để phát hiện ca thiếu người. |
| **5. Đăng ký khả dụng** | `tuan_dang_kys`<br>JOIN `dang_ky_ca_kha_dungs` | `TuanDangKy`<br>`DangKyCaKhaDung` | `nhan_vien_id`, `thu_trong_tuan`, `ca_mau_id`, `trang_thai` ('AVAILABLE'/'BUSY') | Ràng buộc cứng: CẤM xếp khi nhân viên báo BẬN (`BUSY`). Ràng buộc mềm: ƯU TIÊN cộng điểm khi nhân viên báo RẢNH (`AVAILABLE`). |
| **6. Đơn xin nghỉ phép** | `yeu_cau_nghis` | `YeuCauNghi` | `nhan_vien_id`, `tu_ngay`, `den_ngay`, `trang_thai` ('APPROVED') | Ràng buộc cứng: CẤM phân công nhân viên vào ngày đã có đơn xin nghỉ được Quản lý phê duyệt. |
| **7. Ràng buộc hệ thống** | `rang_buoc` | `RangBuoc` | `ma_rang_buoc`, `ten_rang_buoc`, `loai_rang_buoc`, `gia_tri` (JSON) | Cấu hình bật/tắt (`enabled`) và các chỉ số ngưỡng (`value`) của 11 quy tắc xếp lịch. |

### Cấu trúc JSON Payload gửi sang Python Service
Payload được đóng gói theo chuẩn Pydantic schema `DuLieuDauVao`:
```json
{
  "week_monday": "2026-11-16",
  "shifts": [
    { "id": 1, "code": "morning", "name": "Ca sáng", "start_time": "06:00:00", "end_time": "12:00:00", "duration_hours": 6.0, "status": "ACTIVE" },
    { "id": 2, "code": "afternoon", "name": "Ca chiều", "start_time": "12:00:00", "end_time": "17:00:00", "duration_hours": 5.0, "status": "ACTIVE" },
    { "id": 3, "code": "evening", "name": "Ca tối", "start_time": "17:00:00", "end_time": "21:00:00", "duration_hours": 4.0, "status": "ACTIVE" }
  ],
  "roles": [
    { "id": 4, "name": "Phục vụ" },
    { "id": 2, "name": "Pha chế" },
    { "id": 3, "name": "Thu ngân" }
  ],
  "employees": [
    { "id": 1, "code": "NV001", "name": "Nguyễn Văn A", "role_tag_id": 4, "contract_type": "FULLTIME", "max_hours_week": 40.0, "status": "ACTIVE" }
  ],
  "demands": [
    { "date": "2026-11-16", "day_index": 0, "shift_id": 1, "role_tag_id": 4, "required_count": 3 }
  ],
  "availabilities": [
    { "employee_id": 1, "day_index": 0, "shift_id": 1, "status": "AVAILABLE" }
  ],
  "approved_leaves": [
    { "employee_id": 1, "date": "2026-11-18" }
  ],
  "constraints": [
    { "code": "MIN_REST_HOURS", "category": "HARD", "enabled": true, "value": 12.0 },
    { "code": "FAIR_WORKING_HOURS", "category": "SOFT", "enabled": true }
  ],
  "solver_config": {
    "max_time_seconds": 15.0,
    "num_workers": 4
  }
}
```

---

## 6. PHÂN TÍCH PYTHON SCHEDULING ENGINE (FASTAPI & CLI)

Phương thức `goiPythonSolver(array $payload)` trong `XepLichController.php` (dòng 195–240) áp dụng **cơ chế kép (Dual Execution Strategy) có khả năng tự phục hồi (Fault-tolerant)**:

```mermaid
flowchart TD
    A["Laravel chuẩn bị Payload JSON"] --> B{"1. Gọi HTTP POST\nhttp://127.0.0.1:8001/api/v1/xep-lich\n(Connect timeout: 3s, Total: 30s)"}
    B -->|Thành công HTTP 200| C["Nhận JSON Kết quả"]
    B -->|Mất kết nối / Service chưa bật| D["2. Tự động chuyển sang CLI Fallback\nChạy process: python main.py --solve"]
    D --> E["Truyền JSON qua stdin pipe\nĐọc kết quả từ stdout pipe"]
    E -->|Thành công| C
    E -->|Lỗi Process| F["Throw Exception báo lỗi rõ ràng"]
```

### Kiến trúc module Python (`scheduling-service/`):
1. **`main.py`**:
   - Dòng 10–33: Chế độ CLI độc lập (`--solve`). Khi nhận tham số này, file xử lý trực tiếp qua stdin/stdout mà **không import FastAPI hay AnyIO/asyncio**. Thiết kế này loại trừ 100% lỗi Winsock Socket `[WinError 10106]` thường gặp khi PHP Process khởi chạy tiến trình con trên hệ điều hành Windows.
   - Dòng 35–105: FastAPI Server cung cấp endpoint HTTP `POST /api/v1/xep-lich`.
2. **`bo_may_xep_lich/xu_ly_du_lieu.py`**:
   - Định nghĩa các Pydantic Schema kiểm tra kiểu dữ liệu tĩnh.
   - Lớp `KiemTraDuLieu`: Xử lý giao giờ ca, tính thời gian ca đêm sang sáng hôm sau.
3. **`bo_may_xep_lich/mo_hinh_xep_lich.py`**:
   - Nơi thiết lập biến quyết định, ràng buộc toán học và hàm mục tiêu bằng `ortools.sat.python.cp_model`.
4. **`bo_may_xep_lich/bo_may_xep_lich.py`**:
   - Lớp điều phối `BoMayXepLich`: Cấu hình solver đa luồng (`num_search_workers = 4`), chạy `solver.Solve(model)`, trích xuất phân công và thống kê tỷ lệ đáp ứng (`fulfillment_rate`).

---

## 7. CÁCH GOOGLE OR-TOOLS CP-SAT XỬ LÝ BÀI TOÁN TỐI ƯU

### 7.1. Các biến quyết định (Decision Variables)
Trong `mo_hinh_xep_lich.py` (dòng 66–76, 100–132):
- **$x\_role[e, d, s, r] \in \{0, 1\}$**: Biến nhị phân (BoolVar). Bằng $1$ nếu nhân viên $e$ được phân công vào ca $s$ ngày $d$ với vai trò chuyên môn $r$; ngược lại bằng $0$.
- **$x\_shift[e, d, s] \in \{0, 1\}$**: Biến nhị phân. Bằng $1$ nếu nhân viên $e$ có làm việc trong ca $s$ ngày $d$.
  $$\sum_{r} x\_role[e, d, s, r] = x\_shift[e, d, s] \quad (\text{Một nhân viên chỉ giữ 1 vai trò trong 1 ca})$$
- **$w[e, d] \in \{0, 1\}$**: Biến nhị phân. Bằng $1$ nếu nhân viên $e$ có ít nhất một ca làm việc trong ngày $d$.
  $$w[e, d] = \max_{s} (x\_shift[e, d, s])$$
- **$slack[d, s, r] \ge 0$**: Biến số nguyên (IntVar). Đại diện cho **số lượng nhân viên bị thiếu hụt** so với định biên yêu cầu.

### 7.2. Các Ràng Buộc Cứng (Hard Constraints) – Tuyệt đối không được vi phạm
1. **Đáp ứng định biên có bù thiếu hụt (Demand Satisfaction with Slack):**
   $$\sum_{e} x\_role[e, d, s, r] + slack[d, s, r] = \text{RequiredCount}[d, s, r]$$
   *Ý nghĩa:* Thuật toán luôn khả thi (không bị crash INFEASIBLE khi thiếu nhân sự) nhờ biến bù $slack$.
2. **Đúng vai trò chuyên môn (`MATCH_ROLE_TAG`):**
   Nếu bật ràng buộc và nhân viên $e$ không có chứng chỉ/vai trò $r$ ($\text{role}[e] \neq r$), cưỡng chế:
   $$x\_role[e, d, s, r] = 0$$
3. **Tôn trọng đơn nghỉ phép đã duyệt (`NO_SHIFT_ON_APPROVED_LEAVE`):**
   Nếu ngày $d$ nhân viên có đơn nghỉ phép đã được duyệt, cưỡng chế $w[e, d] = 0$.
4. **Không xếp ca khi nhân viên báo BẬN (`BUSY`):**
   Nếu nhân viên đăng ký trạng thái `BUSY` cho ca $(d, s)$, cưỡng chế $x\_shift[e, d, s] = 0$.
5. **Không xếp trùng ca (`NO_OVERLAP`):**
   Nếu hai ca $s_1$ và $s_2$ có khoảng thời gian giao nhau trong cùng ngày $d$:
   $$x\_shift[e, d, s_1] + x\_shift[e, d, s_2] \le 1$$
6. **Số ca tối đa trong một ngày (`MAX_SHIFTS_PER_DAY`):**
   $$\sum_{s} x\_shift[e, d, s] \le \text{MaxShiftsPerDay} \quad (\text{Mặc định: } 1 \text{ ca/ngày})$$
7. **Số giờ làm việc tối đa mỗi ngày (`MAX_HOURS_PER_DAY`):**
   $$\sum_{s} (x\_shift[e, d, s] \times \text{Duration}[s]) \le \text{MaxHoursPerDay} \quad (\text{Mặc định: } 8 \text{ giờ/ngày})$$
8. **Thời gian nghỉ tối thiểu giữa 2 ca liên tiếp (`MIN_REST_HOURS`):**
   Khoảng cách từ giờ kết thúc ca hôm trước đến giờ bắt đầu ca hôm sau phải $\ge 12$ giờ. Nếu vi phạm:
   $$x\_shift[e, d, s_{\text{trước}}] + x\_shift[e, d+1, s_{\text{sau}}] \le 1$$
9. **Không xếp ca tối rồi ca sáng hôm sau (`NO_NIGHT_TO_MORNING`):**
   Cấm ghép cặp ca tối ngày $d$ và ca sáng ngày $d+1$.
10. **Số ngày làm việc liên tiếp tối đa (`MAX_CONSECUTIVE_DAYS`):**
    Trong bất kỳ cửa sổ $(K+1)$ ngày liên tiếp nào (với $K = \text{MaxConsecutiveDays}$, mặc định là 6 ngày):
    $$\sum_{i=0}^{K} w[e, d + i] \le K \quad (\text{Bắt buộc có ít nhất 1 ngày nghỉ trong tuần})$$
11. **Giới hạn số giờ làm việc tối đa mỗi tuần (`MAX_HOURS_PER_WEEK`):**
    $$\sum_{d} \sum_{s} (x\_shift[e, d, s] \times \text{Duration}[s]) \le \text{MaxHoursWeek} \quad (\text{Mặc định: } 40 \text{ giờ/tuần})$$

### 7.3. Các Ràng Buộc Mềm (Soft Constraints) – Tối ưu hóa điểm số
1. **Ưu tiên ca nhân viên đăng ký rảnh (`PREFER_STAFF_AVAILABILITY`):**
   Khi nhân viên đăng ký `AVAILABLE` cho ca $(d, s)$, cộng điểm thưởng $\text{Reward} = 100$.
2. **Phân bổ giờ làm và số ca công bằng (`FAIR_WORKING_HOURS`):**
   Được áp dụng theo từng nhóm vai trò chuyên môn (Role-based Fairness):
   - Tính mục tiêu bình quân: $\text{TargetShifts} = \frac{\text{Tổng ca cần}}{\text{Số nhân viên trong role}}$.
   - Phạt độ chênh lệch cực đại giữa người làm nhiều nhất và ít nhất: $\text{Penalty}_{\text{Disparity}} = (\text{MaxShifts} - \text{MinShifts}) \times 800$.
   - Phạt lệch số ca so với ngưỡng trần/sàn: $(\text{DevOver} + \text{DevUnder}) \times 300$.
   - Phạt nếu nhân viên có khả dụng nhưng bị gán 0 ca (chống bỏ quên nhân viên): $\text{Penalty}_{\text{Zero}} = 5000$.
   - Phạt độ lệch giờ làm việc so với giờ trung bình: $|\text{Minutes}[e] - \text{TargetMinutes}| \times 2$.
3. **Chia đều ca cuối tuần (`BALANCE_WEEKEND_SHIFTS`):**
   Phạt chênh lệch số ca Thứ 7 & Chủ nhật so với mức bình quân: $|\text{WeekendShifts}[e] - \text{AvgWeekend}| \times 50$.

### 7.4. Hàm Mục Tiêu (Objective Function)
Mô hình giải bài toán tối ưu đa mục tiêu (Multi-objective Optimization) thông qua việc kết hợp tuyến tính có trọng số:
$$\min \left( \sum \text{Phạt Thiếu Người} + \sum \text{Phạt Bất Công Bằng} + \sum \text{Phạt Lệch Cuối Tuần} - \sum \text{Thưởng Lịch Rảnh} \right)$$
Trong đó:
- Hệ số phạt thiếu người cực lớn: $W_{\text{slack}} = 100,000$ (Ưu tiên số 1: Điền đủ người vào ca).
- Hệ số phạt 0 ca: $W_{\text{zero}} = 5,000$.
- Hệ số phạt chênh lệch số ca: $W_{\text{disparity}} = 800$.
- Hệ số phạt lệch định biên: $W_{\text{deviance}} = 300$.
- Hệ số thưởng đáp ứng nguyện vọng rảnh: $W_{\text{avail}} = 100$.
- Hệ số phạt lệch ca cuối tuần: $W_{\text{weekend}} = 50$.

---

## 8. PHÂN TÍCH LUỒNG LƯU LỊCH VÀO DATABASE & PHÊ DUYỆT

Sau khi Python Solver trả kết quả JSON về Laravel Controller:

```
[KetQuaXepLich JSON]
        |
        v
XepLichController::taoLichTuDong()
        |
        +---> Kiểm tra solver_status: 'OPTIMAL' hoặc 'FEASIBLE'
        |
        +---> DB::beginTransaction()
                 |
                 +---> 1. Tìm hoặc tạo LichLamViec (trang_thai: 'DRAFT')
                 |        Nếu đã có DRAFT cũ: Xóa sạch PhanCongCa cũ, tăng phien_ban = phien_ban + 1
                 |
                 +---> 2. Duyệt qua mảng assignments (kết quả từ Python)
                 |        Ánh xạ (date, shift_id, role_id) -> nhu_cau_ca_id
                 |
                 +---> 3. PhanCongCa::insert($batchPhanCong) (Bulk Insert)
                 |        trang_thai: 'ASSIGNED', xac_nhan: 0
                 |
        +---> DB::commit()
        |
        +---> Dựng ma trận 21 ô schedulesMap trả về cho React Frontend
```

### 8.1. Cấu trúc lưu trữ và quan hệ bảng:
- **Bảng `lich_lam_viecs`:** Đại diện cho một tuần làm việc.
  - Các trường: `lich_id`, `tu_ngay` (Thứ 2), `den_ngay` (Chủ nhật), `trang_thai` (`DRAFT` / `CONFIRMED`), `phien_ban` (1, 2, 3...), `tao_boi` (ID Quản lý).
- **Bảng `phan_cong_cas`:** Đại diện cho từng suất trực của nhân viên.
  - Các trường: `phan_cong_id`, `lich_id` (FK nối `lich_lam_viecs`), `nhan_vien_id` (FK nối `nhan_viens`), `ca_mau_id` (FK nối `ca_maus`), `nhu_cau_ca_id` (FK nối `nhu_cau_cas`), `ngay_lam`, `trang_thai` (`ASSIGNED` / `CONFIRMED`), `xac_nhan` (0/1).
- **Tính toàn vẹn dữ liệu:** Sử dụng `DB::beginTransaction()` và `DB::rollBack()`. Nếu có bất kỳ lỗi nào trong quá trình insert, toàn bộ dữ liệu sẽ được phục hồi nguyên trạng, không bao giờ sinh ra dữ liệu rác.

### 8.2. Nghiệp vụ Phê duyệt / Công bố lịch chính thức
- Sau khi xem bản nháp trên giao diện, Quản lý nhấn **"Xác nhận lịch"**.
- Frontend gọi API: `POST /api/schedule/confirm` kèm `{ weekMonday }`.
- Phương thức xử lý: `XepLichController::xacNhanLich(Request $request)` (dòng 752–801):
  ```php
  $lich->update([
      'trang_thai' => 'CONFIRMED',
      'updated_at' => Carbon::now(),
  ]);

  PhanCongCa::where('lich_id', $lich->lich_id)->update([
      'trang_thai' => 'CONFIRMED',
      'xac_nhan'   => 1,
      'updated_at' => Carbon::now(),
  ]);
  ```
- **Ý nghĩa nghiệp vụ:** 
  1. Khi lịch chuyển sang `CONFIRMED`, nhân viên đăng nhập vào trang cá nhân sẽ chính thức nhìn thấy ca trực của mình (thông qua `LichNhanVienController::getLichCuaToi`).
  2. Nút "Tạo lịch bằng OR-Tools" ở giao diện Manager sẽ bị **khóa hoàn toàn** (`disabled`), ngăn chặn việc vô tình bấm ghi đè làm xáo trộn lịch làm việc đã ban hành.

---

## 9. HỆ THỐNG SƠ ĐỒ HOẠT ĐỘNG (MERMAID DIAGRAMS)

### Sơ đồ 1: Tổng quan luồng tạo lịch tự động từ UI đến Solver

```mermaid
flowchart TD
    subgraph UI["1. React Frontend (SchedulePage.jsx)"]
        A1["Manager chọn Tuần cần tạo lịch"] --> A2["Kiểm tra/Thiết lập Nhu cầu nhân sự & Bật/tắt Ràng buộc"]
        A2 --> A3["Nhấn nút 'Tạo lịch bằng OR-Tools'"]
        A3 --> A4["AutoGenerateModal mở ra xác nhận"]
        A4 --> A5["Nhấn 'Bắt đầu tạo lịch' (handleRunORTools)"]
    end

    subgraph Backend["2. Laravel Backend (XepLichController.php)"]
        B1["POST /api/schedule/auto-generate"]
        B2{"Tuần đã CONFIRMED?"}
        B3["Lấy dữ liệu từ MySQL:\nCaMau, NhanVien, NhuCau, DangKy, NghiPhep, RangBuoc"]
        B4["Đóng gói JSON DuLieuDauVao"]
        B5{"Gọi Python Solver\n(HTTP Service:8001)"}
        B6["CLI Fallback:\npython main.py --solve"]
    end

    subgraph Engine["3. Python Service (OR-Tools CP-SAT)"]
        C1["Xác thực Schema Pydantic"]
        C2["Khởi tạo biến: x_role, x_shift, w, slack"]
        C3["Áp dụng 11 Ràng buộc Cứng & Mềm"]
        C4["CP-SAT Solver tối ưu hàm mục tiêu"]
        C5["Trích xuất Assignments & Thống kê"]
    end

    subgraph Storage["4. MySQL & Hiển thị"]
        D1["Lưu DB Transaction:\nLichLamViec (DRAFT) + PhanCongCa (ASSIGNED)"]
        D2["Dựng ma trận 21 ô trả về JSON"]
        D3["Frontend cập nhật Grid Matrix 21 ô tức thì"]
    end

    A5 --> B1
    B1 --> B2
    B2 -- Có --> ERR["Báo lỗi 400: Đã xác nhận, không thể tạo lại"]
    B2 -- Không --> B3
    B3 --> B4 --> B5
    B5 -- HTTP 200 --> C1
    B5 -- Mất kết nối --> B6 --> C1
    C1 --> C2 --> C3 --> C4 --> C5
    C5 --> D1 --> D2 --> D3
```

---

### Sơ đồ 2: Sequence Diagram tương tác chi tiết giữa các thành phần

```mermaid
sequenceDiagram
    autonumber
    actor Manager as Quản lý (Manager)
    participant FE as React Frontend (SchedulePage)
    participant API as Laravel Route (api.php)
    participant CTRL as XepLichController (Laravel)
    participant DB as MySQL Database
    participant PY as Python Scheduling Engine
    participant OR as Google OR-Tools CP-SAT

    Manager->>FE: Bấm "Tạo lịch bằng OR-Tools" -> "Bắt đầu tạo lịch"
    FE->>API: POST /api/schedule/auto-generate { weekMonday }
    API->>CTRL: taoLichTuDong($request)
    
    CTRL->>DB: Kiểm tra LichLamViec (đã CONFIRMED chưa?)
    DB-->>CTRL: Chưa xác nhận (Hợp lệ)
    
    CTRL->>DB: layDuLieuXepLich() (Query 7 bảng)
    DB-->>CTRL: shifts, roles, employees, demands, availabilities, leaves, constraints
    
    CTRL->>PY: HTTP POST /api/v1/xep-lich (Payload JSON)
    Note over CTRL,PY: Nếu HTTP lỗi -> Tự động chạy CLI Fallback (main.py --solve)
    
    PY->>OR: Khởi tạo biến quyết định (x_role, x_shift, w, slack)
    PY->>OR: Áp dụng Ràng buộc Cứng (Hard) & Ràng buộc Mềm (Soft)
    PY->>OR: Thiết lập Hàm mục tiêu (Minimize Phạt - Thưởng)
    OR->>OR: Solve(model)
    OR-->>PY: Trạng thái: OPTIMAL / FEASIBLE
    
    PY-->>CTRL: JSON KetQuaXepLich (assignments, unfilled, stats)
    
    CTRL->>DB: DB::beginTransaction()
    CTRL->>DB: Update/Create LichLamViec (trang_thai = 'DRAFT')
    CTRL->>DB: PhanCongCa::insert($batchPhanCong)
    CTRL->>DB: DB::commit()
    
    CTRL-->>FE: HTTP 200 JSON (schedulesMap, assignments, statistics)
    FE-->>Manager: Render ma trận lịch 21 ca, hiển thị thông báo thành công
```

---

### Sơ đồ 3: Luồng xử lý bài toán tối ưu trong mô hình toán học (OR-Tools)

```mermaid
graph TD
    subgraph Input["DỮ LIỆU ĐẦU VÀO"]
        I1["Nhân viên Staff ACTIVE"]
        I2["Ca mẫu & Giờ làm"]
        I3["Định biên Nhu cầu (Ngày, Ca, Role)"]
        I4["Đăng ký Rảnh / Bận"]
        I5["Đơn nghỉ phép đã duyệt"]
    end

    subgraph Variables["BIẾN QUYẾT ĐỊNH (CP-SAT)"]
        V1["x_role[e, d, s, r]: Gán nhân viên - ca - vai trò"]
        V2["x_shift[e, d, s]: Nhân viên có làm ca đó không"]
        V3["w[e, d]: Ngày làm việc"]
        V4["slack[d, s, r]: Biến bù thiếu nhân sự"]
    end

    subgraph HardConstraints["RÀNG BUỘC CỨNG (BẮT BUỘC)"]
        H1["1. Đúng vai trò chuyên môn (MATCH_ROLE_TAG)"]
        H2["2. Không xếp ngày nghỉ phép đã duyệt (NO_LEAVE)"]
        H3["3. Cấm xếp ca khi báo BẬN (BUSY)"]
        H4["4. Không xếp trùng giờ ca (NO_OVERLAP)"]
        H5["5. Giới hạn ca/ngày (<= 1) & giờ/ngày (<= 8h)"]
        H6["6. Nghỉ giữa 2 ca liên tiếp >= 12h (MIN_REST)"]
        H7["7. Không xếp ca tối rồi ca sáng hôm sau"]
        H8["8. Không làm việc quá 6 ngày liên tiếp"]
        H9["9. Giới hạn giờ/tuần (<= 40h)"]
    end

    subgraph SoftConstraints["RÀNG BUỘC MỀM (TỐI ƯU HÓA)"]
        S1["Ưu tiên ca nhân viên báo RẢNH (Reward +100)"]
        S2["Chia đều giờ & ca trong nhóm vai trò (Fairness)"]
        S3["Chống 0 ca cho nhân viên có khả dụng (Penalty 5000)"]
        S4["Chia đều ca làm việc cuối tuần T7/CN"]
    end

    subgraph Objective["HÀM MỤC TIÊU (MINIMIZE)"]
        OBJ["MIN = (100.000 * Thiếu Người) + (Phạt Bất Công Bằng) - (100 * Đáp Ứng Lịch Rảnh)"]
    end

    Input --> Variables
    Variables --> HardConstraints
    Variables --> SoftConstraints
    HardConstraints --> Objective
    SoftConstraints --> Objective
    Objective --> SOLVER["Google OR-Tools CP-SAT Solver"]
    SOLVER --> OUTPUT["Phương Án Phân Công Tối Ưu (Assignments)"]
```

---

## 10. KỊCH BẢN THỰC CHIẾN DEMO TRƯỚC GIẢNG VIÊN

> **Tình huống Demo:** Quản lý cửa hàng cần xếp lịch làm việc cho **10 nhân viên** trong tuần từ **16/11/2026 đến 22/11/2026**. Cửa hàng có 3 ca mỗi ngày (Sáng, Chiều, Tối), hoạt động 7 ngày (tổng cộng 21 ca).

| Bước | Diễn biến thực tế của hệ thống | Tệp mã nguồn liên quan | Hàm / Vị trí dòng code |
| :---: | :--- | :--- | :--- |
| **1** | Manager mở trang "Tạo lịch tự động", chọn tuần 16/11/2026. Frontend tải cấu hình ràng buộc và nhu cầu nhân sự. | `SchedulePage.jsx`<br>`useScheduleManagement.js` | `SchedulePage.jsx:21`<br>`useScheduleManagement.js:101` |
| **2** | Hệ thống nạp danh sách 10 nhân viên STAFF active và danh mục 3 vai trò (Phục vụ, Pha chế, Thu ngân). | `ScheduleController.php` | `ScheduleController.php:262, 295` |
| **3** | Hệ thống nạp bảng đăng ký khả dụng tuần 16/11 (nhân viên NV001 đăng ký Rảnh sáng T2, Bận tối T6). | `XepLichController.php` | `XepLichController.php:115–135` |
| **4** | Hệ thống nạp đơn xin nghỉ phép đã duyệt (nhân viên NV003 nghỉ ngày Thứ 4). | `XepLichController.php` | `XepLichController.php:138–154` |
| **5** | Manager kiểm tra định biên nhu cầu nhân sự (Ca sáng cần 3 Phục vụ, 2 Pha chế, 1 Thu ngân). | `ShiftDemandCard.jsx` | `ShiftDemandCard.jsx:188` |
| **6** | Manager bấm **"Tạo lịch bằng OR-Tools"** -> Modal xác nhận mở ra -> Bấm **"Bắt đầu tạo lịch"**. | `AutoGenerateModal.jsx`<br>`useScheduleManagement.js` | `AutoGenerateModal.jsx:94`<br>`useScheduleManagement.js:389` |
| **7** | Frontend gửi request HTTP `POST /api/schedule/auto-generate` kèm `{ weekMonday: "2026-11-16" }`. | `scheduleService.js` | `scheduleService.js:83–86` |
| **8** | Laravel kiểm tra tính hợp lệ, nạp dữ liệu từ 7 bảng MySQL và gửi sang Python Service qua HTTP/CLI. | `XepLichController.php` | `XepLichController.php:195, 273` |
| **9** | Python OR-Tools khởi tạo biến nhị phân `x_role`, áp dụng 11 quy tắc và giải bài toán tối ưu trong 0.25 giây. | `mo_hinh_xep_lich.py`<br>`bo_may_xep_lich.py` | `mo_hinh_xep_lich.py:438`<br>`bo_may_xep_lich.py:98` |
| **10** | Python trả về kết quả 42 phân công (Assignments). Laravel mở Database Transaction, lưu vào bảng `lich_lam_viecs` và `phan_cong_cas` với trạng thái `DRAFT`. | `XepLichController.php` | `XepLichController.php:330–387` |
| **11** | Frontend nhận ma trận lịch, render bảng 21 ca. Manager kiểm tra: NV003 không bị xếp vào Thứ 4, không ai bị làm ca tối rồi sáng hôm sau. | `ScheduleMatrixCard.jsx` | `ScheduleMatrixCard.jsx:110` |
| **12** | Manager bấm **"Xác nhận lịch"**. Hệ thống cập nhật trạng thái `CONFIRMED`. Nhân viên mở app thấy ngay ca trực chính thức của mình. | `XepLichController.php`<br>`LichNhanVienController.php` | `XepLichController.php:781`<br>`LichNhanVienController.php:45` |

---

## 11. BỘ 15 CÂU HỎI – ĐÁP BẢO VỆ CHUYÊN SÂU

### Câu 1: Tại sao nhóm lại sử dụng Google OR-Tools CP-SAT mà không dùng thuật toán Di truyền (Genetic Algorithm) hay Heuristic thông thường?
> **Trả lời:** Bài toán xếp lịch làm việc (Staff Scheduling) có số lượng ràng buộc cứng mang tính pháp lý rất khắt khe (Luật Lao động: nghỉ giữa ca $\ge 12$h, số giờ tối đa $\le 40$h/tuần, cấm xếp ngày nghỉ phép).
> - Các thuật toán Heuristic/Genetic Algorithm tiếp cận theo hướng xấp xỉ ngẫu nhiên, rất dễ rơi vào cực trị địa phương (local optima) và thường vi phạm các ràng buộc cứng khi không gian tìm kiếm bị thu hẹp.
> - **Google OR-Tools CP-SAT** là bộ giải quy hoạch thỏa mãn ràng buộc dựa trên SAT Solver hiện đại nhất hiện nay. CP-SAT sử dụng kỹ thuật *Conflict-Driven Clause Learning (CDCL)* và *Lazy Clause Generation*, đảm bảo toán học rằng: **Mọi phương án sinh ra đều thỏa mãn 100% ràng buộc cứng**, đồng thời tìm ra nghiệm tối ưu toàn cục (Global Optimal) cho các ràng buộc mềm chỉ trong vài giây.

### Câu 2: Tại sao lại tách riêng Python Service thay vì viết thuật toán trực tiếp bằng PHP trong Laravel?
> **Trả lời:**
> 1. **Hiệu năng và thư viện chuyên dụng:** Thư viện Google OR-Tools được viết bằng C++ và cung cấp binding hiệu năng cao cho Python. PHP hiện không có bộ solver tương đương cho bài toán CP-SAT.
> 2. **Kiến trúc phân tách trách nhiệm (Separation of Concerns):** Laravel làm nhiệm vụ API Gateway, quản lý người dùng, phân quyền Sanctum, lưu trữ CRUD và ORM; còn Python đóng vai trò một Microservice chuyên biệt xử lý tác vụ tính toán nặng (Compute-intensive).
> 3. **Khả năng mở rộng (Scalability):** Dịch vụ Python có thể dễ dàng đóng gói thành Docker container để scale độc lập trên các cụm máy chủ hoặc Kubernetes khi số lượng nhân viên và chi nhánh tăng cao.

### Câu 3: Dữ liệu nào trong hệ thống quyết định trực tiếp việc nhân viên có được phân công vào một ca hay không?
> **Trả lời:** Quyết định phân công phụ thuộc đồng thời vào 4 nhóm dữ liệu:
> 1. **Vai trò chuyên môn (`role_tag_id`):** Nhân viên phải có vai trò khớp với vai trò ca yêu cầu (Ràng buộc cứng `MATCH_ROLE_TAG`).
> 2. **Lịch bận (`BUSY`) và Đơn nghỉ phép (`APPROVED`):** Tuyệt đối không phân công nếu nhân viên báo bận hoặc đã được duyệt nghỉ.
> 3. **Lịch sử ca liền kề:** Không được vi phạm ca tối hôm trước – ca sáng hôm sau, nghỉ giữa 2 ca $\ge 12$h.
> 4. **Trọng số điểm thưởng lịch rảnh (`AVAILABLE`):** Nếu nhân viên báo rảnh, thuật toán sẽ cộng điểm thưởng $100$ vào hàm mục tiêu, giúp nhân viên được ưu tiên xếp vào ca đó.

### Câu 4: Nếu trong một tuần không có nhân viên nào nộp đơn đăng ký lịch rảnh/bận thì hệ thống xử lý thế nào?
> **Trả lời:** Trong mã nguồn `XepLichController.php` (dòng 296–301), hệ thống có bước tiền kiểm tra:
> ```php
> if (empty($duLieuDauVao['availabilities'])) {
>     return response()->json([
>         'status'  => false,
>         'message' => 'Chưa có nhân viên nào đăng ký lịch rảnh/bận cho tuần... Vui lòng kiểm tra và gửi đăng ký trước khi tạo lịch.',
>     ], 422);
> }
> ```
> Backend sẽ chủ động từ chối với HTTP 422 và yêu cầu Quản lý nhắc nhở nhân sự hoàn thành đăng ký trước khi xếp lịch, đảm bảo tính công bằng và dân chủ trong quản trị nhân sự.

### Câu 5: Nếu tổng nhu cầu nhân sự trong tuần lớn hơn tổng số nhân viên khả dụng (thiếu người) thì hệ thống có bị lỗi không?
> **Trả lời:** **Không bị lỗi.** Trong mô hình toán học (`mo_hinh_xep_lich.py` dòng 127–131, 161), nhóm đã đưa vào kỹ thuật **Biến bù (Slack Variable)**:
> $$\sum x\_role + slack = \text{RequiredCount}$$
> Thay vì ép buộc cứng phải đủ người (dẫn đến bài toán bị `INFEASIBLE` và sập chương trình), hệ thống cho phép $slack > 0$ nhưng phạt trọng số cực nặng ($100,000$ điểm cho mỗi người thiếu).
> Kết quả: OR-Tools vẫn tìm ra phương án xếp người tối ưu nhất có thể cho các nhân sự hiện có, đồng thời trả về danh sách `unfilled_demands` để Quản lý biết chính xác ca nào đang thiếu bao nhiêu người để kịp thời tạo ca mở (Open Shift).

### Câu 6: Làm thế nào thuật toán đảm bảo nhân viên không bao giờ bị xếp trùng ca trong một ngày?
> **Trả lời:** Được kiểm soát chặt chẽ qua 2 ràng buộc cứng (`mo_hinh_xep_lich.py` dòng 223–238):
> 1. Ràng buộc `NO_OVERLAP`: Hệ thống duyệt qua tất cả các cặp ca $(c_1, c_2)$. Nếu khoảng thời gian của 2 ca giao nhau, thuật toán đặt ràng buộc:
>    $$x\_shift[e, d, c_1] + x\_shift[e, d, c_2] \le 1$$
> 2. Ràng buộc `MAX_SHIFTS_PER_DAY`: Khống chế tổng số ca trong ngày $\sum x\_shift[e, d, c] \le 1$ (hoặc giá trị trần cấu hình). Do đó, một nhân viên không bao giờ có thể xuất hiện ở 2 ca trùng giờ nhau.

### Câu 7: Làm thế nào để đảm bảo thời gian nghỉ ngơi giữa hai ca làm việc liên tiếp?
> **Trả lời:** Trong `mo_hinh_xep_lich.py` (dòng 261–283) kết hợp lớp `KiemTraDuLieu::kiemTraCaDemSangSom`:
> Thuật toán duyệt qua từng ngày $d \in [0..5]$ và ngày tiếp theo $d+1$. Với mọi cặp ca $(c_{\text{trước}}, c_{\text{sau}})$, hàm tính toán số giờ nghỉ:
> $$\text{RestHours} = (24 \times 60 - \text{EndMinutes}[c_{\text{trước}}]) + \text{StartMinutes}[c_{\text{sau}}]$$
> Nếu $\text{RestHours} < \text{MinRestHours}$ (mặc định $12$ giờ), mô hình kích hoạt ràng buộc:
> $$x\_shift[e, d, c_{\text{trước}}] + x\_shift[e, d+1, c_{\text{sau}}] \le 1$$
> Ngăn chặn hoàn toàn việc xếp ca tối muộn (về lúc 22:00) rồi lại xếp ca sáng sớm hôm sau (bắt đầu lúc 06:00).

### Câu 8: Hàm mục tiêu của bài toán tối ưu hóa điều gì?
> **Trả lời:** Hàm mục tiêu tối ưu hóa 3 yếu tố nghiệp vụ quan trọng (`mo_hinh_xep_lich.py` dòng 428–436):
> 1. **Tối đa hóa mức độ phủ ca:** Giảm thiểu tối đa số lượng nhân sự bị thiếu ($W = 100,000$).
> 2. **Tối đa hóa mức độ hài lòng của nhân viên:** Xếp đúng ca nhân viên đã đăng ký rảnh (Thưởng $100$ điểm cho mỗi ca thỏa mãn).
> 3. **Tối đa hóa tính công bằng:** Phạt chênh lệch số ca và số giờ làm giữa các nhân viên trong cùng một vai trò, phạt trường hợp có nhân viên bị 0 ca, và chia đều các ca trực cuối tuần (Thứ 7 & Chủ nhật).

### Câu 9: Nếu mô hình gặp trạng thái không tìm được lời giải (INFEASIBLE) thì hệ thống xử lý ra sao?
> **Trả lời:** Trong `XepLichController.php` (dòng 308–315):
> Khi Solver trả về `solver_status = 'INFEASIBLE'`, Controller bắt trạng thái này và trả về JSON mã lỗi HTTP 422:
> ```json
> {
>   "status": false,
>   "solver_status": "INFEASIBLE",
>   "message": "Không tìm thấy phương án thỏa mãn các ràng buộc bắt buộc.",
>   "warnings": [...]
> }
> ```
> Frontend sẽ hiển thị thông báo để Manager biết rằng các ràng buộc cứng đang xung đột nhau (ví dụ: tất cả nhân viên đều báo bận vào cùng một ngày), từ đó Manager có thể nới lỏng ràng buộc hoặc yêu cầu nhân sự hỗ trợ.

### Câu 10: Tại sao sau khi OR-Tools tạo lịch xong, Manager vẫn phải thực hiện thao tác duyệt lịch?
> **Trả lời:**
> 1. **Vai trò thẩm quyền và trách nhiệm pháp lý:** Thuật toán máy tính đóng vai trò hỗ trợ ra quyết định (Decision Support System), quyền ban hành lịch chính thức thuộc về người Quản lý.
> 2. **Bản nháp cho phép tinh chỉnh thủ công:** Sau khi tạo tự động, lịch được lưu dưới dạng `DRAFT`. Manager có thể mở modal chi tiết từng ca để hoán đổi, thêm nhân sự đặc cách theo các yếu tố phát sinh ngoài đời thực mà thuật toán chưa nắm bắt được.
> 3. **Bảo vệ hiển thị:** Chỉ khi Manager bấm **"Xác nhận lịch"** (`CONFIRMED`), lịch mới được hiển thị trên giao diện của nhân viên, tránh trường hợp nhân viên nhìn thấy lịch nháp đang trong quá trình điều chỉnh.

### Câu 11: Làm sao hệ thống đảm bảo dữ liệu lịch được lưu chính xác, không bị mất mát hay sinh dữ liệu rác nếu mất điện hoặc server gặp sự cố?
> **Trả lời:** Quá trình lưu dữ liệu trong `XepLichController.php` (dòng 329–387) được bọc kín trong **Database Transaction**:
> ```php
> DB::beginTransaction();
> try {
>     // Lưu/Cập nhật LichLamViec
>     // Xóa phân công cũ nếu có
>     // Bulk insert PhanCongCa
>     DB::commit();
> } catch (\Exception $e) {
>     DB::rollBack();
> }
> ```
> Đảm bảo tính chất **ACID (Atomicity - Nguyên tử)**: Toàn bộ quá trình tạo lịch thành công 100% hoặc không có bất kỳ thay đổi nào được ghi vào cơ sở dữ liệu.

### Câu 12: Nếu dịch vụ Python (FastAPI) bị tắt hoặc gặp sự cố mạng thì hệ thống có chạy được không?
> **Trả lời:** **Vẫn chạy bình thường.** Hệ thống được thiết kế với cơ chế **CLI Fallback tự phục hồi** (`XepLichController.php` dòng 218–239).
> Khi gọi HTTP tới cổng `8001` bị lỗi kết nối (`ConnectionException`), Laravel sẽ tự động chuyển sang khởi chạy tiến trình CLI độc lập:
> `python main.py --solve`
> truyền dữ liệu qua đường ống `stdin` và nhận kết quả từ `stdout`. Do đó, hệ thống không phụ thuộc hoàn toàn vào việc FastAPI daemon có đang bật hay không.

### Câu 13: Hệ thống xử lý thế nào nếu Manager muốn tạo lại lịch cho một tuần đã có lịch nháp từ trước?
> **Trả lời:** Trong `XepLichController.php` (dòng 332–352):
> Nếu tuần đó đã tồn tại một bản ghi `LichLamViec` ở trạng thái `DRAFT`:
> 1. Hệ thống xóa toàn bộ các phân công cũ trong `phan_cong_cas` của lịch đó (`where('lich_id', $lich->lich_id)->delete()`).
> 2. Tự động tăng số phiên bản: `phien_ban = phien_ban + 1`.
> 3. Chèn các phân công mới vào.
> Cơ chế này đảm bảo không bao giờ bị trùng lặp phân công ca và lưu giữ được lịch sử phiên bản xếp lịch.

### Câu 14: Quản lý có thể tạo lịch nhiều lần cho một tuần được không?
> **Trả lời:**
> - **Khi lịch đang là DRAFT:** Quản lý có thể bấm tạo lại bao nhiêu lần tùy ý. Mỗi lần tạo lại, hệ thống sẽ làm mới dữ liệu và tăng `phien_ban`.
> - **Khi lịch đã CONFIRMED (Đã công bố):** Hệ thống khóa hoàn toàn cả ở nút bấm Frontend lẫn kiểm tra Backend (trả về lỗi HTTP 400). Muốn tạo lại, Quản lý phải hủy công bố hoặc chỉnh sửa thủ công để tránh làm đảo lộn kế hoạch làm việc của nhân viên.

### Câu 15: Kết quả giải của thuật toán có đảm bảo luôn đạt mức tối ưu toàn cục (Optimal) không?
> **Trả lời:** Có 2 trường hợp:
> 1. **OPTIMAL:** Thuật toán đã chứng minh được về mặt toán học rằng không thể tồn tại bất kỳ phương án nào khác có điểm số phạt thấp hơn phương án tìm được trong không gian nghiệm.
> 2. **FEASIBLE:** Trong trường hợp bài toán có quy mô quá lớn và phức tạp, nếu thời gian tìm kiếm chạm ngưỡng giới hạn thời gian (`max_time_seconds = 15.0` giây cấu hình trong solver), bộ giải CP-SAT sẽ dừng lại và trả về **phương án tốt nhất tìm được cho đến thời điểm đó**. Phương án này vẫn đảm bảo thỏa mãn 100% các ràng buộc cứng.

---

## 12. ĐÁNH GIÁ ĐIỂM ĐÃ TRIỂN KHAI VS. CẦN CẢI TIẾN

### 12.1. Những điểm mạnh đã hoàn thiện 100%
- [x] Kiến trúc 3 tầng phân định ranh giới rõ ràng giữa Giao diện (React), Nghiệp vụ (Laravel) và Thuật toán tối ưu (Python OR-Tools).
- [x] Cơ chế Dual-mode (HTTP FastAPI + CLI Fallback) loại bỏ lỗi Winsock 10106 trên Windows và tăng độ sẵn sàng của hệ thống.
- [x] Sử dụng biến bù `slack` để bài toán luôn tìm được lời giải khả thi kể cả khi thiếu nhân sự, chỉ ra chính xác số lượng thiếu hụt.
- [x] Tích hợp đầy đủ các quy định của Bộ luật Lao động Việt Nam 2019 (Nghỉ giữa ca $\ge 12$h, tối đa 8h/ngày, 40h/tuần, nghỉ tối thiểu 24h liên tục mỗi tuần).
- [x] Cơ chế Phân bổ công bằng theo từng nhóm vai trò chuyên môn (Role-based Fairness), chống bỏ quên nhân viên (chống 0 ca).
- [x] Database Transaction bảo vệ toàn vẹn dữ liệu khi ghi vào MySQL.
- [x] Phân quyền Sanctum và Role Middleware (`MANAGER`) bảo vệ API đầu cuối.

### 12.2. Những điểm có thể cải tiến trong tương lai
- **Lưu trữ phiên bản đầy đủ (Snapshot History):** Hiện tại khi tạo lại bản nháp, hệ thống tăng `phien_ban` nhưng xóa các phân công cũ của bản nháp trước đó. Có thể cải tiến bằng cách lưu trạng thái lịch sử (Archive) để Manager có thể so sánh giữa các phiên bản xếp lịch khác nhau.
- **WebSocket cập nhật thời gian thực:** Hiện tại Frontend hiển thị spinner giả lập và chờ kết quả trả về từ API. Khi số lượng nhân viên lên đến hàng trăm người và thời gian giải kéo dài, có thể tích hợp Laravel Echo / WebSockets để thông báo tiến trình giải thuật toán theo thời gian thực.

---

## 13. DANH SÁCH TỆP MÃ NGUỒN CẦN MỞ KHI THUYẾT TRÌNH

Khi trình bày trước Giảng viên và Hội đồng, hãy chuẩn bị mở sẵn các tệp sau trong IDE để giải thích trực tiếp:

1. **Frontend UI & Hook:**
   - [`smart-scheduling/src/pages/manager/schedule/SchedulePage.jsx`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/smart-scheduling/src/pages/manager/schedule/SchedulePage.jsx) (Dòng 130–144: Nút Tạo lịch; dòng 211–218: Modal xác nhận).
   - [`smart-scheduling/src/pages/manager/schedule/hooks/useScheduleManagement.js`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/smart-scheduling/src/pages/manager/schedule/hooks/useScheduleManagement.js) (Dòng 389–423: Hàm `handleRunORTools`).
   - [`smart-scheduling/src/services/scheduleService.js`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/smart-scheduling/src/services/scheduleService.js) (Dòng 83–86: Hàm `generateScheduleORTools`).
2. **Backend Router & Controller:**
   - [`Be_tao_lich/routes/api.php`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/Be_tao_lich/routes/api.php) (Dòng 181–186: Khai báo route `/schedule/auto-generate`).
   - [`Be_tao_lich/app/Http/Controllers/XepLichController.php`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/Be_tao_lich/app/Http/Controllers/XepLichController.php):
     - Dòng 26–190: Hàm `layDuLieuXepLich` (Truy vấn 7 bảng dữ liệu).
     - Dòng 195–240: Hàm `goiPythonSolver` (HTTP + CLI Fallback).
     - Dòng 246–388: Hàm `taoLichTuDong` (Pre-validation, gọi solver, DB Transaction lưu lịch).
     - Dòng 752–801: Hàm `xacNhanLich` (Công bố lịch CONFIRMED).
3. **Python Scheduling Engine:**
   - [`scheduling-service/main.py`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/scheduling-service/main.py) (Dòng 10–33: CLI Runner; dòng 76–97: FastAPI endpoint).
   - [`scheduling-service/bo_may_xep_lich/mo_hinh_xep_lich.py`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/scheduling-service/bo_may_xep_lich/mo_hinh_xep_lich.py):
     - Dòng 100–132: Khởi tạo biến nhị phân $x\_role$, $x\_shift$, $w$ và biến bù $slack$.
     - Dòng 133–176: Ràng buộc định biên & vai trò chuyên môn.
     - Dòng 177–207: Ràng buộc lịch bận & đơn nghỉ phép đã duyệt.
     - Dòng 208–249: Ràng buộc không trùng ca, trần số ca/giờ mỗi ngày.
     - Dòng 250–294: Ràng buộc nghỉ $\ge 12$h và không làm quá 6 ngày liên tiếp.
     - Dòng 295–426: Ràng buộc công bằng (Fairness) và chia đều cuối tuần.
     - Dòng 427–436: Hàm mục tiêu $Minimize$.
   - [`scheduling-service/bo_may_xep_lich/bo_may_xep_lich.py`](file:///c:/xampp/htdocs/SMART-%20SCHEDULING2/SMART-%20SCHEDULING2/scheduling-service/bo_may_xep_lich/bo_may_xep_lich.py) (Dòng 87–99: Gọi `solver.Solve(model)` đa luồng và trích xuất kết quả).

