"""Gọi Gemini qua generateContent (HTTP thuần): function calling cho trợ lý, JSON thuần cho gợi ý. Tự chuyển mô hình dự phòng khi quá tải."""

from __future__ import annotations

import logging
import time
from typing import Any

import httpx

from ..config import settings
from .errors import LlmError

log = logging.getLogger("ai-service")

RUN_SQL = {
    "name": "run_sql",
    "description": "Chạy một câu SELECT chỉ đọc (MySQL) trên các view ai_* và trả về tối đa vài trăm dòng.",
    "parameters": {
        "type": "OBJECT",
        "properties": {"sql": {"type": "STRING", "description": "Một câu SELECT duy nhất, không dấu chấm phẩy."}},
        "required": ["sql"],
    },
}

RETRYABLE = (429, 503, 500, 502, 504)
SWITCH_MODEL = (404, 429, 503)  # lỗi thuộc về mô hình: thử mô hình khác


def _models() -> list[str]:
    seen: list[str] = []
    for m in [settings.model, *settings.fallback_models]:
        if m and m not in seen:
            seen.append(m)
    return seen


def _call(body: dict[str, Any], retries: int = 2) -> tuple[dict[str, Any], str]:
    """Thử lần lượt các mô hình; trả về (phản hồi, tên mô hình đã dùng)."""
    if not settings.gemini_key:
        raise LlmError("Chưa cấu hình GEMINI_API_KEY.")
    headers = {"x-goog-api-key": settings.gemini_key, "content-type": "application/json"}
    last = ""
    for model in _models():
        url = f"{settings.gemini_url.rstrip('/')}/models/{model}:generateContent"
        for attempt in range(retries):
            try:
                r = httpx.post(url, headers=headers, json=body, timeout=settings.llm_timeout)
            except httpx.HTTPError as e:
                last = f"Không gọi được dịch vụ mô hình: {e}"
                break
            if r.status_code == 200:
                return r.json(), model
            last = f"Mô hình {model} trả lỗi {r.status_code}: {r.text[:300]}"
            if r.status_code in SWITCH_MODEL:
                log.warning(last)
                break  # sang mô hình dự phòng ngay
            if r.status_code not in RETRYABLE or attempt == retries - 1:
                raise LlmError(last)
            time.sleep(1.5 * (attempt + 1))
    raise LlmError(last or "Không có mô hình khả dụng.")


def generate(system: str, contents: list[dict[str, Any]]) -> dict[str, Any]:
    body = {
        "systemInstruction": {"parts": [{"text": system}]},
        "contents": contents,
        "tools": [{"functionDeclarations": [RUN_SQL]}],
        "generationConfig": {"maxOutputTokens": settings.max_tokens, "temperature": 0.2},
    }
    data, _ = _call(body)
    return data


def generate_with_tools(system: str, contents: list[dict[str, Any]], declarations: list[dict[str, Any]]) -> tuple[dict[str, Any], str]:
    """Một bước trò chuyện có function calling. Trả về (phản hồi thô, tên mô hình)."""
    body: dict[str, Any] = {
        "systemInstruction": {"parts": [{"text": system}]},
        "contents": contents,
        "generationConfig": {"maxOutputTokens": 4096, "temperature": 0.2},
    }
    if declarations:
        body["tools"] = [{"functionDeclarations": declarations}]
    return _call(body)


def generate_json(prompt: str, max_tokens: int = 2048) -> tuple[str, str]:
    """Hỏi mô hình và bắt trả JSON. Trả về (văn bản JSON, tên mô hình đã dùng)."""
    body = {
        "contents": [{"role": "user", "parts": [{"text": prompt}]}],
        "generationConfig": {"maxOutputTokens": max_tokens, "temperature": 0.2, "responseMimeType": "application/json"},
    }
    data, model = _call(body)
    cands = data.get("candidates") or []
    parts = ((cands[0].get("content") or {}).get("parts") or []) if cands else []
    text = "".join(p.get("text", "") for p in parts if p.get("text") and not p.get("thought")).strip()
    if not text:
        raise LlmError("Mô hình không trả về nội dung.")
    return text, model
