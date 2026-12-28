import type { APIRoute } from "astro";
import { getSiteSettingsData } from "../../lib/content";
import { getBinding, getRuntimeEnv } from "../../lib/env";

export const prerender = false;

const SUCCESS_FALLBACK = "Pesan berhasil dikirim!";
const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

interface D1PreparedStatementLike {
	bind(...values: unknown[]): D1PreparedStatementLike;
	run(): Promise<unknown>;
}

interface D1DatabaseLike {
	prepare(query: string): D1PreparedStatementLike;
}

interface CfContextLike {
	waitUntil?: (promise: Promise<unknown>) => void;
}

interface ContactValues {
	name: string;
	email: string;
	phone: string | null;
	subject: string | null;
	message: string;
}

function asRecord(value: unknown): Record<string, unknown> {
	return value && typeof value === "object" ? (value as Record<string, unknown>) : {};
}

function trimValue(value: unknown): string {
	if (typeof value === "string") return value.trim();
	if (typeof value === "number") return String(value).trim();
	return "";
}

function charLength(value: string): number {
	return Array.from(value).length;
}

async function readPayload(request: Request): Promise<Record<string, unknown>> {
	const contentType = (request.headers.get("content-type") || "").toLowerCase();

	if (contentType.includes("application/json")) {
		try {
			return asRecord(await request.json());
		} catch {
			return {};
		}
	}

	if (contentType.includes("form")) {
		try {
			const formData = await request.formData();
			const result: Record<string, unknown> = {};
			formData.forEach((value, key) => {
				result[key] = typeof value === "string" ? value : "";
			});
			return result;
		} catch {
			return {};
		}
	}

	return {};
}

function validate(payload: Record<string, unknown>): {
	errors: Record<string, string>;
	values: ContactValues;
} {
	const errors: Record<string, string> = {};

	const name = trimValue(payload.name);
	const email = trimValue(payload.email);
	const phone = trimValue(payload.phone);
	const subject = trimValue(payload.subject);
	const message = trimValue(payload.message);

	if (!name) {
		errors.name = "Nama wajib diisi.";
	} else if (charLength(name) > 255) {
		errors.name = "Nama maksimal 255 karakter.";
	}

	if (!email) {
		errors.email = "Email wajib diisi.";
	} else if (charLength(email) > 255) {
		errors.email = "Email maksimal 255 karakter.";
	} else if (!EMAIL_PATTERN.test(email)) {
		errors.email = "Format email tidak valid.";
	}

	if (charLength(phone) > 20) {
		errors.phone = "No. WhatsApp maksimal 20 karakter.";
	}

	if (charLength(subject) > 255) {
		errors.subject = "Subjek maksimal 255 karakter.";
	}

	if (!message) {
		errors.message = "Pesan wajib diisi.";
	}

	return {
		errors,
		values: {
			name,
			email,
			phone: phone || null,
			subject: subject || null,
			message,
		},
	};
}

async function verifyTurnstile(secret: string, token: string, remoteIp: string): Promise<boolean> {
	try {
		const params = new URLSearchParams({ secret, response: token });
		if (remoteIp) params.set("remoteip", remoteIp);

		const response = await fetch("https://challenges.cloudflare.com/turnstile/v0/siteverify", {
			method: "POST",
			headers: { "Content-Type": "application/x-www-form-urlencoded" },
			body: params.toString(),
		});
		if (!response.ok) return false;
		const result = (await response.json()) as { success?: boolean };
		return result?.success === true;
	} catch (error) {
		console.error("[contact] Turnstile verification failed:", error);
		return false;
	}
}

async function sendNotification(values: ContactValues): Promise<void> {
	const apiKey = getRuntimeEnv("RESEND_API_KEY");
	const notifyTo = getRuntimeEnv("CONTACT_NOTIFICATION_EMAIL");
	if (!apiKey || !notifyTo) return;

	const from = getRuntimeEnv("CONTACT_FROM_EMAIL") || "Golden Horse Batam <onboarding@resend.dev>";
	const subjectLine = values.subject
		? `[Website] ${values.subject} - ${values.name}`
		: `[Website] Pesan baru dari ${values.name}`;
	const text = [
		"Nama: " + values.name,
		"Email: " + values.email,
		"No. WhatsApp: " + (values.phone || "-"),
		"Subjek: " + (values.subject || "-"),
		"",
		values.message,
	].join("\n");

	try {
		const response = await fetch("https://api.resend.com/emails", {
			method: "POST",
			headers: {
				Authorization: `Bearer ${apiKey}`,
				"Content-Type": "application/json",
			},
			body: JSON.stringify({
				from,
				to: [notifyTo],
				reply_to: values.email,
				subject: subjectLine,
				text,
			}),
		});
		if (!response.ok) {
			console.error("[contact] Resend notification failed:", response.status, await response.text());
		}
	} catch (error) {
		console.error("[contact] Resend notification error:", error);
	}
}

function jsonResponse(data: unknown, status: number): Response {
	return new Response(JSON.stringify(data), {
		status,
		headers: { "Content-Type": "application/json; charset=utf-8" },
	});
}

function redirectResponse(request: Request, path: string): Response {
	return new Response(null, {
		status: 303,
		headers: { Location: new URL(path, request.url).toString() },
	});
}

export const POST: APIRoute = async ({ request, locals }) => {
	const contentType = (request.headers.get("content-type") || "").toLowerCase();
	const accept = (request.headers.get("accept") || "").toLowerCase();
	const wantsJson = contentType.includes("application/json") || accept.includes("application/json");

	const respondError = (status: number, message: string, errors?: Record<string, string>): Response => {
		if (wantsJson) {
			return jsonResponse(errors ? { success: false, message, errors } : { success: false, message }, status);
		}
		return redirectResponse(request, "/contact?error=1");
	};

	const payload = await readPayload(request);

	// Honeypot: silently accept without storing when filled by bots.
	if (trimValue(payload._hp)) {
		const { settings } = await getSiteSettingsData();
		const message = settings.contact_success_message || SUCCESS_FALLBACK;
		if (wantsJson) return jsonResponse({ success: true, message }, 200);
		return redirectResponse(request, "/contact?sent=1");
	}

	const { errors, values } = validate(payload);
	if (Object.keys(errors).length > 0) {
		return respondError(422, "Periksa kembali isian Anda.", errors);
	}

	const turnstileSecret = getRuntimeEnv("TURNSTILE_SECRET_KEY");
	if (turnstileSecret) {
		const token = trimValue(payload["cf-turnstile-response"]);
		if (!token) {
			return respondError(422, "Verifikasi keamanan wajib diselesaikan.", {
				turnstile: "Verifikasi keamanan wajib diselesaikan.",
			});
		}
		const remoteIp =
			request.headers.get("cf-connecting-ip") || request.headers.get("x-forwarded-for")?.split(",")[0]?.trim() || "";
		const verified = await verifyTurnstile(turnstileSecret, token, remoteIp);
		if (!verified) {
			return respondError(422, "Verifikasi keamanan gagal. Silakan coba lagi.", {
				turnstile: "Verifikasi keamanan gagal. Silakan coba lagi.",
			});
		}
	}

	const db = getBinding<D1DatabaseLike>("DB");
	if (!db) {
		console.error("[contact] D1 binding \"DB\" is not available.");
		return respondError(500, "Layanan kontak sedang tidak tersedia. Silakan hubungi kami via WhatsApp.");
	}

	try {
		await db
			.prepare(
				"CREATE TABLE IF NOT EXISTS contacts (" +
					"id TEXT PRIMARY KEY, " +
					"name TEXT NOT NULL, " +
					"email TEXT NOT NULL, " +
					"phone TEXT, " +
					"subject TEXT, " +
					"message TEXT NOT NULL, " +
					"created_at TEXT NOT NULL)",
			)
			.run();

		await db
			.prepare(
				"INSERT INTO contacts (id, name, email, phone, subject, message, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)",
			)
			.bind(
				crypto.randomUUID(),
				values.name,
				values.email,
				values.phone,
				values.subject,
				values.message,
				new Date().toISOString(),
			)
			.run();
	} catch (error) {
		console.error("[contact] Failed to store contact message:", error);
		return respondError(500, "Maaf, pesan gagal disimpan. Silakan coba lagi atau hubungi kami via WhatsApp.");
	}

	const notification = sendNotification(values);
	const cfContext = (locals as { cfContext?: CfContextLike } | undefined)?.cfContext;
	const waitUntil = cfContext?.waitUntil;
	if (typeof waitUntil === "function") {
		waitUntil.call(cfContext, notification);
	} else {
		await notification;
	}

	const { settings } = await getSiteSettingsData();
	const message = settings.contact_success_message || SUCCESS_FALLBACK;
	if (wantsJson) return jsonResponse({ success: true, message }, 200);
	return redirectResponse(request, "/contact?sent=1");
};
