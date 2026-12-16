/**
 * Extract plain text from multilingual JSON payloads or return plain strings as-is.
 * Supports: [{"lang_code":"vi","content":"..."}], objects, or plain text.
 */
export function localizedText(value, preferredLang = "vi") {
  if (value == null || value === "") {
    return "";
  }

  if (typeof value !== "string" && typeof value !== "object") {
    return String(value);
  }

  let items = value;
  let suffix = "";
  if (typeof value === "string") {
    const trimmed = value.trim();
    if (!(trimmed.startsWith("[") || trimmed.startsWith("{"))) {
      return value;
    }
    try {
      items = JSON.parse(trimmed);
    } catch (e) {
      // Legacy: multilingual JSON with a plain suffix like " (Copy)"
      const match = trimmed.match(/^(\[[\s\S]*?\])(.*)$/);
      if (match) {
        try {
          items = JSON.parse(match[1]);
          suffix = (match[2] || "").trim();
        } catch (inner) {
          return value;
        }
      } else {
        return value;
      }
    }
  }

  const withSuffix = (text) => {
    if (!suffix) return text;
    return `${text} ${suffix}`.trim();
  };

  if (!Array.isArray(items)) {
    if (items && typeof items === "object" && items.content != null) {
      return withSuffix(String(items.content));
    }
    return typeof value === "string" ? value : "";
  }

  const preferred = items.find(
    (item) => item && (item.lang_code === preferredLang || item.langCode === preferredLang)
  );
  if (preferred && preferred.content != null) {
    return withSuffix(String(preferred.content));
  }

  const first = items[0];
  if (first && first.content != null) {
    return withSuffix(String(first.content));
  }

  return typeof value === "string" ? value : "";
}
