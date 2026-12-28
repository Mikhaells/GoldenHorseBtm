import { env as cloudflareEnv } from "cloudflare:workers";

/**
 * Read a runtime variable/secret. Checks the Cloudflare Workers env first
 * (production bindings and secrets), then Vite's import.meta.env / process.env
 * for local development convenience.
 */
export function getRuntimeEnv(name: string): string | undefined {
	const cf = cloudflareEnv as unknown as Record<string, unknown> | undefined;
	const fromCf = cf?.[name];
	if (typeof fromCf === "string" && fromCf.length > 0) return fromCf;

	const meta = (import.meta as unknown as { env?: Record<string, unknown> }).env;
	const fromMeta = meta?.[name];
	if (typeof fromMeta === "string" && fromMeta.length > 0) return fromMeta;

	if (typeof process !== "undefined" && process.env) {
		const fromProcess = process.env[name];
		if (typeof fromProcess === "string" && fromProcess.length > 0) return fromProcess;
	}

	return undefined;
}

/** Read a Cloudflare binding (D1, R2, KV, ...). */
export function getBinding<T = unknown>(name: string): T | undefined {
	const cf = cloudflareEnv as unknown as Record<string, unknown> | undefined;
	return cf?.[name] as T | undefined;
}
