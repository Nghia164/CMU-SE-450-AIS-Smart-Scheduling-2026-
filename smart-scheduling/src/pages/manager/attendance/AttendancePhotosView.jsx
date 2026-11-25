// =============================================================================
// FILE NÀY LÀM GÌ: Chế độ xem "Ảnh check-in" theo ngày/ca và danh sách chưa check-in (Manager)
// Loại: View Component
// =============================================================================

import { useEffect, useMemo, useRef, useState } from "react";
import { AlertTriangle, CameraOff, Clock, ImageOff, Users, ZoomIn } from "lucide-react";
import { Modal } from "../../../components/FormKit";
import { StatusPill } from "../../../components/TableKit";
import { inputClass } from "../../../components/PageKit";
import { formatShiftName } from "../../../lib/formatters";
import { fetchAttendancePhotoBlobUrl } from "../../../services/attendanceService";
import { STATUS_HEX, STATUS_VI, WarningBadges } from "./attendanceHelpers";

/**
 * Thẻ hiển thị từng ảnh check-in qua endpoint riêng tư (axios blob + URL.createObjectURL).
 */
function PhotoCard({ row, blobUrl, loadError, onZoom }) {
  const status = row.photo_status || (row.has_photo ? "available" : "none");

  return (
    <div className="rounded-2xl border border-slate-200/90 bg-white overflow-hidden shadow-2xs flex flex-col">
      <div className="relative aspect-[4/3] bg-slate-100 flex items-center justify-center overflow-hidden">
        {status === "available" ? (
          blobUrl ? (
            <button
              type="button"
              onClick={() => onZoom({ row, blobUrl })}
              className="group relative h-full w-full cursor-pointer focus:outline-none"
              aria-label={`Phóng to ảnh check-in của ${row.employeeName}`}
            >
              <img
                src={blobUrl}
                alt={`Ảnh check-in ${row.employeeName}`}
                className="h-full w-full object-cover transition-transform duration-200 group-hover:scale-[1.02]"
              />
              <span className="absolute right-2.5 bottom-2.5 inline-flex items-center gap-1 rounded-lg bg-[#0F172A]/75 px-2 py-1 text-[11.5px] font-medium text-white opacity-90 group-hover:opacity-100">
                <ZoomIn className="h-3.5 w-3.5" /> Phóng to
              </span>
            </button>
          ) : loadError ? (
            <div className="px-4 text-center text-[12.5px] text-slate-500 space-y-1">
              <ImageOff className="mx-auto h-6 w-6 text-slate-400" />
              <p>{loadError}</p>
            </div>
          ) : (
            <span className="text-[12.5px] text-slate-500">Đang tải ảnh...</span>
          )
        ) : status === "expired" ? (
          <div className="px-4 text-center text-[12.5px] text-slate-500 space-y-1">
            <Clock className="mx-auto h-6 w-6 text-slate-400" />
            <p className="font-medium text-slate-600">Ảnh đã hết hạn lưu</p>
          </div>
        ) : (
          <div className="px-4 text-center text-[12.5px] text-slate-500 space-y-1">
            <CameraOff className="mx-auto h-6 w-6 text-slate-400" />
            <p className="font-medium text-slate-600">Không có ảnh</p>
          </div>
        )}
      </div>

      <div className="p-3.5 space-y-2 flex-1 flex flex-col justify-between">
        <div>
          <div className="flex items-start justify-between gap-2">
            <div className="min-w-0">
              <p className="font-semibold text-[14px] text-[#0F172A] truncate">{row.employeeName}</p>
              <p className="text-[12px] text-slate-500 truncate">
                {row.employeeId} • {formatShiftName(row.shiftName)}
              </p>
            </div>
            <StatusPill hex={STATUS_HEX[row.status]}>{STATUS_VI[row.status] ?? row.status}</StatusPill>
          </div>

          <div className="mt-2 flex items-center justify-between text-[12.5px] text-slate-600 tabular-nums">
            <span>Giờ vào: <strong className="text-[#0F172A]">{row.checkIn || "—"}</strong></span>
            {row.khoang_cach_vao != null && (
              <span className="text-slate-500">Cách {row.khoang_cach_vao} m</span>
            )}
          </div>
        </div>

        <WarningBadges warnings={row.canh_bao} />
      </div>
    </div>
  );
}

export default function AttendancePhotosView({ rows = [], defaultDate }) {
  const availableDates = useMemo(() => {
    const set = new Set(rows.map((r) => r.iso).filter(Boolean));
    return Array.from(set).sort((a, b) => (a < b ? 1 : -1));
  }, [rows]);

  const initialDate = useMemo(() => {
    if (defaultDate && availableDates.includes(defaultDate)) return defaultDate;
    return availableDates[0] || defaultDate || "";
  }, [availableDates, defaultDate]);

  const [selectedDate, setSelectedDate] = useState(initialDate);
  const [selectedShift, setSelectedShift] = useState("all");
  const [zoomed, setZoomed] = useState(null);

  const [blobMap, setBlobMap] = useState({});
  const [errMap, setErrMap] = useState({});
  const activeUrlsRef = useRef({});

  // Đồng bộ ngày chọn nếu dữ liệu kỳ làm việc thay đổi và ngày cũ không còn trong kỳ
  const effectiveDate = useMemo(() => {
    if (selectedDate && availableDates.includes(selectedDate)) return selectedDate;
    return initialDate;
  }, [selectedDate, availableDates, initialDate]);

  const dayRows = useMemo(
    () => rows.filter((r) => !effectiveDate || r.iso === effectiveDate),
    [rows, effectiveDate]
  );

  const shiftOptions = useMemo(() => {
    const set = new Set(dayRows.map((r) => r.shiftName).filter(Boolean));
    return Array.from(set);
  }, [dayRows]);

  const effectiveShift = shiftOptions.includes(selectedShift) ? selectedShift : "all";

  const scopedRows = useMemo(
    () => dayRows.filter((r) => effectiveShift === "all" || r.shiftName === effectiveShift),
    [dayRows, effectiveShift]
  );

  const checkedInRows = useMemo(
    () => scopedRows.filter((r) => Boolean(r.checkIn || r.check_in_at)),
    [scopedRows]
  );

  const notCheckedInRows = useMemo(
    () => scopedRows.filter((r) => !r.checkIn && !r.check_in_at),
    [scopedRows]
  );

  // Tải ảnh qua axios blob cho các dòng có photo_status === "available"
  useEffect(() => {
    let cancelled = false;
    const targets = checkedInRows.filter(
      (r) => (r.photo_status === "available" || r.has_photo) && !activeUrlsRef.current[r.phan_cong_ca_id]
    );

    targets.forEach((r) => {
      const id = r.phan_cong_ca_id;
      fetchAttendancePhotoBlobUrl(id)
        .then((url) => {
          if (cancelled) {
            URL.revokeObjectURL(url);
            return;
          }
          activeUrlsRef.current[id] = url;
          setBlobMap((prev) => ({ ...prev, [id]: url }));
        })
        .catch((err) => {
          if (cancelled) return;
          const msg = err?.response?.status === 404 ? "Ảnh đã hết hạn lưu" : "Không tải được ảnh";
          setErrMap((prev) => ({ ...prev, [id]: msg }));
        });
    });

    return () => {
      cancelled = true;
    };
  }, [checkedInRows]);

  // Giải phóng toàn bộ Object URL khi unmount component
  useEffect(() => {
    const urls = activeUrlsRef;
    return () => {
      Object.values(urls.current).forEach((u) => URL.revokeObjectURL(u));
      urls.current = {};
    };
  }, []);

  return (
    <div className="space-y-4">
      {/* Thanh chọn Ngày & Ca riêng cho chế độ Ảnh check-in */}
      <div className="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200/80 bg-[#F4F7F9] px-4 py-3">
        <div className="flex flex-wrap items-center gap-3">
          <div className="flex items-center gap-2">
            <label htmlFor="photo-view-date" className="text-[13px] font-medium text-slate-700">
              Ngày:
            </label>
            <select
              id="photo-view-date"
              value={effectiveDate}
              onChange={(e) => setSelectedDate(e.target.value)}
              className={`${inputClass} w-44`}
            >
              {availableDates.length === 0 ? (
                <option value="">Không có ngày làm việc</option>
              ) : (
                availableDates.map((d) => (
                  <option key={d} value={d}>
                    {d.split("-").reverse().join("/")}
                  </option>
                ))
              )}
            </select>
          </div>

          <div className="flex items-center gap-2">
            <label htmlFor="photo-view-shift" className="text-[13px] font-medium text-slate-700">
              Ca:
            </label>
            <select
              id="photo-view-shift"
              value={effectiveShift}
              onChange={(e) => setSelectedShift(e.target.value)}
              className={`${inputClass} w-44`}
            >
              <option value="all">Tất cả ca ({dayRows.length})</option>
              {shiftOptions.map((name) => (
                <option key={name} value={name}>
                  {name}
                </option>
              ))}
            </select>
          </div>
        </div>

        <p className="text-[12.5px] text-slate-600">
          Đã check-in: <strong className="text-[#0F172A]">{checkedInRows.length}</strong> • Chưa check-in:{" "}
          <strong className="text-[#0F172A]">{notCheckedInRows.length}</strong>
        </p>
      </div>

      {/* Bố cục 2 phần: Lưới ảnh check-in (trái) + Danh sách Chưa check-in (phải) */}
      <div className="grid gap-5 lg:grid-cols-3 items-start">
        <div className="lg:col-span-2">
          {checkedInRows.length === 0 ? (
            <div className="rounded-2xl border border-dashed border-slate-200 bg-slate-50/50 p-10 text-center text-[14px] text-slate-500">
              Chưa có nhân viên nào check-in trong ngày/ca đã chọn.
            </div>
          ) : (
            <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
              {checkedInRows.map((row) => (
                <PhotoCard
                  key={row.phan_cong_ca_id}
                  row={row}
                  blobUrl={blobMap[row.phan_cong_ca_id]}
                  loadError={errMap[row.phan_cong_ca_id]}
                  onZoom={setZoomed}
                />
              ))}
            </div>
          )}
        </div>

        <aside className="rounded-2xl border border-slate-200/90 bg-white p-4 shadow-2xs space-y-3">
          <div className="flex items-center justify-between border-b border-slate-100 pb-2.5">
            <div className="flex items-center gap-2">
              <span className="grid h-8 w-8 place-items-center rounded-xl bg-[#CBE3F0] text-[#0F172A]">
                <Users className="h-4 w-4" />
              </span>
              <h3 className="text-[15px] font-semibold text-[#0F172A]">
                Chưa check-in ({notCheckedInRows.length})
              </h3>
            </div>
          </div>

          {notCheckedInRows.length === 0 ? (
            <p className="py-6 text-center text-[13px] text-slate-500">
              Tất cả nhân viên trong ca đã check-in.
            </p>
          ) : (
            <ul className="divide-y divide-slate-100 max-h-[520px] overflow-y-auto">
              {notCheckedInRows.map((r) => (
                <li key={r.phan_cong_ca_id} className="py-2.5 flex items-center justify-between gap-2">
                  <div className="min-w-0">
                    <p className="text-[13.5px] font-medium text-[#0F172A] truncate">{r.employeeName}</p>
                    <p className="text-[12px] text-slate-500 truncate">
                      {r.employeeId} • {formatShiftName(r.shiftName)} ({r.scheduled})
                    </p>
                  </div>
                  <StatusPill hex={STATUS_HEX[r.status]}>{STATUS_VI[r.status] ?? r.status}</StatusPill>
                </li>
              ))}
            </ul>
          )}
        </aside>
      </div>

      {/* Modal phóng to ảnh check-in */}
      <Modal
        open={Boolean(zoomed)}
        title={zoomed ? `Ảnh check-in: ${zoomed.row.employeeName}` : "Ảnh check-in"}
        onClose={() => setZoomed(null)}
        maxWidth="max-w-lg"
      >
        {zoomed && (
          <div className="space-y-3 text-left">
            <div className="overflow-hidden rounded-2xl border border-slate-200 bg-slate-950">
              <img
                src={zoomed.blobUrl}
                alt={`Ảnh check-in ${zoomed.row.employeeName}`}
                className="w-full max-h-[65vh] object-contain mx-auto"
              />
            </div>
            <div className="flex flex-wrap items-center justify-between gap-2 text-[13px] text-slate-600">
              <span>
                {formatShiftName(zoomed.row.shiftName)} ({zoomed.row.date}) • Giờ vào:{" "}
                <strong className="text-[#0F172A]">{zoomed.row.checkIn || "—"}</strong>
              </span>
              {zoomed.row.khoang_cach_vao != null && (
                <span>
                  Cách cửa hàng: <strong className="text-[#0F172A]">{zoomed.row.khoang_cach_vao} m</strong>
                  {zoomed.row.do_chinh_xac_vao != null ? ` (sai số ±${Math.round(zoomed.row.do_chinh_xac_vao)} m)` : ""}
                </span>
              )}
            </div>
            {zoomed.row.canh_bao?.length > 0 && (
              <div className="flex items-center gap-1.5 text-[12.5px] text-amber-800">
                <AlertTriangle className="h-4 w-4 shrink-0" />
                <WarningBadges warnings={zoomed.row.canh_bao} />
              </div>
            )}
          </div>
        )}
      </Modal>
    </div>
  );
}
