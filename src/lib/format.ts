/** Format a service price the same way the Laravel `priceFormatted` accessor did. */
export function formatServicePrice(price: unknown, priceNote: unknown): string {
	const note = String(priceNote ?? "").trim();
	const rawPrice = price === null || price === undefined ? "" : String(price).trim();

	if (rawPrice === "") {
		return note !== "" ? note : "-";
	}

	const numeric = Number(rawPrice);
	if (!Number.isFinite(numeric)) {
		return note !== "" ? note : "-";
	}

	const whole = Math.trunc(numeric);
	if (whole === 0 && note !== "") {
		return note;
	}

	const formatted = "Rp " + new Intl.NumberFormat("id-ID").format(whole);
	return note !== "" ? `${formatted} ${note}` : formatted;
}

/** Strip leading emoji/symbols from labels such as "🐴 Sekolah Berkuda" or "💬 Chat WhatsApp". */
export function stripLeadingSymbols(value: string | null | undefined): string {
	return String(value ?? "")
		.replace(/^[^\p{L}\p{N}]+/u, "")
		.trim();
}

/** Build a wa.me link with an optional prefilled message. */
export function waLink(whatsapp: string, text?: string): string {
	const base = `https://wa.me/${whatsapp}`;
	return text ? `${base}?text=${encodeURIComponent(text)}` : base;
}

/** First character of a name, used for the testimonial avatar. */
export function initialOf(name: string): string {
	return Array.from(String(name ?? "").trim())[0] ?? "?";
}

/** Escape HTML special characters. */
export function escapeHtml(value: string | null | undefined): string {
	return String(value ?? "")
		.replace(/&/g, "&amp;")
		.replace(/</g, "&lt;")
		.replace(/>/g, "&gt;")
		.replace(/"/g, "&quot;")
		.replace(/'/g, "&#39;");
}

/** Escape text and convert newlines to `<br />`, matching Laravel's `nl2br(e($text))`. */
export function nl2br(value: string | null | undefined): string {
	return escapeHtml(value).replace(/\r\n|\r|\n/g, "<br />");
}
