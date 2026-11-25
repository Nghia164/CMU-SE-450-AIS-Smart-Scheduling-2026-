# MA TRẬN ĐỐI CHIẾU PHẠM VI CHỨC NĂNG AI CHATBOT MANAGER
**SMART SCHEDULING SYSTEM – PROPOSAL VS THỰC TẾ MYSQL VS HIỆN TRẠNG TRIỂN KHAI**

---

## 1. TỔNG QUAN HỆ THỐNG VÀ ĐỐI TƯỢNG SỬ DỤNG

- **Màn hình mục tiêu:** `/manager/assistant` (Screen ID: `GD-14` trong Proposal và Google Stitch Master Prompt Suite).
- **Đối tượng sử dụng duy nhất (Actor):** Quản lý (Manager). Nhân viên (Staff) tuyệt đối bị chặn truy cập (HTTP 403 Forbidden).
- **Mục tiêu cốt lõi:** Trợ lý hội thoại điều hành nhân sự, phân tích ca trực, đối soát dữ liệu vận hành từ MySQL thật thông qua Backend Laravel và xử lý ngôn ngữ tự nhiên tiếng Việt chuyên nghiệp.

---

## 2. MA TRẬN PHẠM VI NGHIỆP VỤ (SCOPE MATRIX)

| STT | Phân hệ / Ý định nghiệp vụ | Yêu cầu theo Proposal (GD-14) | Bảng MySQL thật liên quan | Quy tắc phân quyền & Dữ liệu | Hiện trạng chatbot trước rà soát | Khoảng trống cần khắc phục (Gap) |
|:---:|:---|:---|:---|:---|:---|:---|
| **1** | **Danh sách & Vị trí nhân viên** | Tra cứu thông tin chuyên môn, vị trí công việc, trạng thái hoạt động của nhân sự. | `nhan_viens`, `tai_khoans`, `role_tags` | **CHỈ STAFF:** Lọc `tai_khoans.vai_tro = 'STAFF'`. Loại trừ Manager. | Lấy toàn bộ 23 nhân sự từ `nhan_viens` bao gồm cả Quản lý Nguyễn Minh Quân. Trả danh sách text 25 người. | Cần join `tai_khoans` lọc `STAFF`. Khi hỏi 1 người phải trả trực tiếp người đó, không in cả danh sách. |
| **2** | **Lịch làm việc & Phân công** | Xem lịch làm việc theo ngày (hôm nay), theo tuần; phân công ca trực của nhân viên. | `phan_cong_cas`, `ca_maus`, `lich_lam_viecs`, `nhan_viens` | Chỉ lấy lịch của nhân viên STAFF trong lịch đã xác nhận (`CONFIRMED`/`PUBLISHED`). | Lấy `phan_cong_cas` không kiểm tra `tai_khoans.vai_tro`. Khi hỏi lịch hôm nay đôi khi nhầm sang danh sách nhân viên. | Chuẩn hóa intent "hôm nay" (`ngay_lam = today`), lọc đúng STAFF, hiển thị dạng bảng lịch trực. |
| **3** | **Chấm công & Điểm danh** | Thống kê số lượt chấm công, tỷ lệ vào/ra, đối soát giờ làm việc thực tế. | `cham_congs`, `phan_cong_cas`, `ca_maus`, `nhan_viens` | Tính theo lượt chấm công thực tế của STAFF có `gio_vao`. | **LỖI NGHIÊM TRỌNG:** Hỏi "bao nhiêu lượt chấm công" bị chuyển nhầm sang báo cáo "đi trễ". | Tách riêng intent tổng lượt chấm công (đếm tổng lượt `gio_vao`) với intent vi phạm đi trễ. |
| **4** | **Vi phạm đi trễ / Về sớm** | Thống kê các trường hợp đi trễ, số phút trễ, thiếu giờ ra của nhân viên trong tuần. | `cham_congs`, `ca_maus`, `phan_cong_cas`, `nhan_viens` | `TIME(gio_vao) > gio_bat_dau` hoặc `phut_di_tre > 0`. Thuộc phạm vi tuần yêu cầu. | Không lọc ngày theo tuần đầy đủ (chỉ lấy 20 bản ghi mới nhất, dẫn đến chỉ có 1-2 ngày gần nhất). | Bổ sung `whereBetween` theo đúng tuần yêu cầu; hiển thị bảng xếp hạng đi trễ. |
| **5** | **Tổng hợp giờ làm việc** | Báo cáo số ca làm và tổng giờ thực tế từ đối soát chấm công của từng nhân viên. | `cham_congs`, `phan_cong_cas`, `nhan_viens`, `tai_khoans` | `TIMESTAMPDIFF(MINUTE, gio_vao, gio_ra)/60`. Chỉ tính STAFF. | Không lọc theo tuần; tính dồn toàn bộ lịch sử; hiển thị dạng danh sách gạch đầu dòng dài. | Bổ sung lọc đúng tuần; hiển thị BẢNG tổng hợp giờ làm việc theo quy tắc 3.2. |
| **6** | **Nghỉ phép & Trạng thái đơn** | Tra cứu ai xin nghỉ tuần này, đếm số đơn đang chờ duyệt, đã duyệt, từ chối. | `yeu_cau_nghis`, `nhan_viens`, `tai_khoans` | Phân biệt rõ `PENDING` (chờ duyệt) và `APPROVED` (đã duyệt). | Khi hỏi "có bao nhiêu đơn chờ duyệt" lại lấy cả đơn đã duyệt; phạm vi ngày cứng nhắc. | Tách rõ bộ lọc trạng thái `PENDING` khi hỏi "chờ duyệt"; hiển thị bảng đơn nghỉ phép. |
| **7** | **Đổi ca làm việc** | Danh sách yêu cầu đổi ca, nhân viên gửi/nhận, lý do, trạng thái phê duyệt. | `yeu_cau_doi_cas`, `nhan_viens` | Lấy yêu cầu đổi ca của nhân viên STAFF, loại bỏ metadata kỹ thuật. | Đang lấy 20 yêu cầu đổi ca gần nhất dạng danh sách. | Chuyển sang hiển thị BẢNG đối soát đổi ca rõ ràng. |
| **8** | **Ca trống & Thiếu người** | Đối soát nhu cầu ca (`nhu_cau_cas`) với phân công thực tế và ca trực mở (`ca_trongs`). | `nhu_cau_cas`, `phan_cong_cas`, `ca_trongs`, `ca_maus` | Số người thiếu = MAX(0, Nhu cầu - Đã phân công STAFF). Chỉ tính lịch `CONFIRMED`. | Chỉ truy vấn bảng `ca_trongs`; không đối chiếu `nhu_cau_cas` với lịch phân công thực tế. | Tích hợp đối soát nhu cầu vs phân công; hiển thị BẢNG ca thiếu người (ngày, ca, cần, thiếu). |
| **9** | **Khảo sát rảnh (Availability)** | Tra cứu nhân viên nào đăng ký khả dụng vào ngày/buổi cụ thể (VD: Chủ nhật). | `dang_ky_ca_kha_dungs`, `tuan_dang_kis`, `nhan_viens`, `tai_khoans` | Lọc `dang_ky_ca_kha_dungs.trang_thai = 'AVAILABLE'`, `thu_trong_tuan in (7, 8)`. | **CHƯA CÓ INTENT:** Hỏi nhân viên đăng ký Chủ nhật bị rơi vào danh sách nhân viên chung. | Bổ sung intent `AVAILABILITY`, truy vấn `dang_ky_ca_kha_dungs`, hiển thị bảng nhân sự rảnh. |
| **10** | **Giải thích lịch tự động** | Giải thích cơ sở phân công, các ràng buộc cứng/mềm được áp dụng (`rang_buoc`). | `rang_buoc`, `lich_lam_viecs`, `phan_cong_cas` | Đọc cấu hình ràng buộc thực tế từ bảng `rang_buoc` (nghỉ 12h, tối đa 9h/ngày, 48h/tuần...). | **CHƯA CÓ INTENT:** Hỏi giải thích lịch bị trả về danh sách ca thô hoặc từ chối ngoài phạm vi. | Bổ sung intent `SCHEDULE_EXPLANATION`, trình bày mục tiêu và các ràng buộc thực sự áp dụng. |
| **11** | **Gợi ý người thay thế ca** | Tích hợp điều hướng và thông tin gợi ý nhân viên thay ca khi có người xin nghỉ. | `AiReplacementService`, `yeu_cau_nghis` | Sử dụng Service hiện có, tuyệt đối không sửa hay tạo trùng lặp `AiReplacementService`. | Chưa có câu trả lời hướng dẫn / kết nối nghiệp vụ thông minh cho Manager. | Bổ sung câu trả lời nghiệp vụ kết nối với module Quản lý đơn nghỉ và gợi ý AI hiện có. |
| **12** | **Phạm vi CẤM: Lương & Bảo mật** | Tuyệt đối cấm hiển thị lương, thưởng, mật khẩu, địa chỉ, số điện thoại, token. | `bang_luongs`, `nhan_viens.muc_luong_gio`, `tai_khoans.mat_khau` | Chặn ở Backend trước khi gọi Gemini. Trả lời đúng câu từ chối chuẩn mực. | Đã chặn thành công với câu trả lời chuẩn mực và HTTP 403 cho Staff. | Duy trì nghiêm ngặt 100%, bảo đảm không rò rỉ trong bất kỳ context nào. |

---

## 3. KẾT LUẬN GIAI ĐOẠN ĐỐI CHIẾU

1. **Về phân quyền vai trò:** Cần chuẩn hóa toàn diện quy tắc `tai_khoans.vai_tro = 'STAFF'` trên tất cả các truy vấn con, loại bỏ dứt điểm Quản lý Nguyễn Minh Quân khỏi các thống kê nhân sự.
2. **Về phân loại ý định:** Cần bổ sung 4 intent còn thiếu (`AVAILABILITY`, `SCHEDULE_EXPLANATION`, `PENDING_LEAVES`, `TOTAL_ATTENDANCE`), sửa lỗi nhầm intent giữa "chấm công" và "đi trễ".
3. **Về cách trình bày:** Chuyển đổi toàn bộ các câu hỏi nhiều nhân viên từ danh sách text sang BẢNG (Table) chuyên nghiệp theo đúng chuẩn Proposal GD-14.

