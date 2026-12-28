/**
 * Workers KV media storage adapter for EmDash.
 *
 * Used instead of R2 on the Cloudflare Workers Free plan: R2 requires enabling
 * a subscription with a payment method, while KV is available without one.
 * Media objects are stored as binary values with their content type, size and
 * last-modified time in KV metadata.
 *
 * Config in astro.config.mjs:
 *   storage: { entrypoint: "/src/storage/kv.ts", config: { binding: "MEDIA_KV" } }
 */

import { env } from "cloudflare:workers";
import type {
	ByteRange,
	DownloadOptions,
	DownloadResult,
	ListOptions,
	ListResult,
	SignedUploadOptions,
	SignedUploadUrl,
	Storage,
	UploadResult,
} from "emdash";
import { EmDashStorageError } from "emdash";

const TRAILING_SLASH_REGEX = /\/$/;
const STORAGE_PREFIX = "media:";

interface KvListKey {
	name: string;
	metadata?: Record<string, unknown> | null;
}

interface KvListResponse {
	keys: KvListKey[];
	list_complete: boolean;
	cursor?: string;
}

/** Minimal subset of the Workers KV binding used by this adapter. */
interface KvNamespaceLike {
	put(
		key: string,
		value: ArrayBuffer,
		options?: { metadata?: Record<string, unknown> },
	): Promise<void>;
	get(
		key: string,
		options: { type: "stream" },
	): Promise<ReadableStream<Uint8Array> | null>;
	getWithMetadata(
		key: string,
		type: "arrayBuffer",
	): Promise<{
		value: ArrayBuffer | null;
		metadata: Record<string, unknown> | null;
	}>;
	delete(key: string): Promise<void>;
	list(options?: {
		prefix?: string;
		limit?: number;
		cursor?: string;
	}): Promise<KvListResponse>;
}

interface StoredMediaMetadata {
	contentType?: unknown;
	size?: unknown;
	lastModified?: unknown;
}

async function bodyToArrayBuffer(
	body: Buffer | Uint8Array | ReadableStream<Uint8Array>,
): Promise<ArrayBuffer> {
	if (body instanceof Uint8Array) {
		const copy = new Uint8Array(body.byteLength);
		copy.set(body);
		return copy.buffer;
	}
	return new Response(body).arrayBuffer();
}

/** Bytes of `range` within a file of `size` bytes, or null when it selects none. */
function resolveRange(
	range: ByteRange,
	size: number,
): { offset: number; length: number } | null {
	if ("suffix" in range) {
		const length = Math.min(range.suffix, size);
		return length > 0 ? { offset: size - length, length } : null;
	}
	const length = Math.min(range.length ?? size, size - range.offset);
	return range.offset >= 0 && length > 0 ? { offset: range.offset, length } : null;
}

function toByteStream(bytes: Uint8Array): ReadableStream<Uint8Array> {
	return new ReadableStream<Uint8Array>({
		start(controller) {
			controller.enqueue(bytes);
			controller.close();
		},
	});
}

function parseLastModified(value: unknown): Date | undefined {
	if (typeof value === "number" && Number.isFinite(value)) return new Date(value);
	if (typeof value === "string") {
		const parsed = Date.parse(value);
		if (!Number.isNaN(parsed)) return new Date(parsed);
	}
	return undefined;
}

export class KvStorage implements Storage {
	private kv: KvNamespaceLike;
	private publicUrl?: string;

	constructor(kv: KvNamespaceLike, publicUrl?: string) {
		this.kv = kv;
		this.publicUrl = publicUrl;
	}

	private storageKey(key: string): string {
		return `${STORAGE_PREFIX}${key}`;
	}

	async upload(options: {
		key: string;
		body: Buffer | Uint8Array | ReadableStream<Uint8Array>;
		contentType: string;
		cacheControl?: string;
	}): Promise<UploadResult> {
		try {
			const bytes = await bodyToArrayBuffer(options.body);
			const metadata: Record<string, unknown> = {
				contentType: options.contentType,
				size: bytes.byteLength,
				lastModified: new Date().toISOString(),
			};
			if (options.cacheControl) metadata.cacheControl = options.cacheControl;

			await this.kv.put(this.storageKey(options.key), bytes, { metadata });

			return {
				key: options.key,
				url: this.getPublicUrl(options.key),
				size: bytes.byteLength,
			};
		} catch (error) {
			if (error instanceof EmDashStorageError) throw error;
			throw new EmDashStorageError(
				`Failed to upload file: ${options.key}`,
				"UPLOAD_FAILED",
				error,
			);
		}
	}

	async download(key: string, options: DownloadOptions = {}): Promise<DownloadResult> {
		try {
			const stored = await this.kv.getWithMetadata(this.storageKey(key), "arrayBuffer");
			if (stored.value === null) {
				throw new EmDashStorageError(`File not found: ${key}`, "NOT_FOUND");
			}

			const meta = (stored.metadata ?? {}) as StoredMediaMetadata;
			const contentType =
				typeof meta.contentType === "string" ? meta.contentType : "application/octet-stream";
			const lastModified = parseLastModified(meta.lastModified);
			const data = new Uint8Array(stored.value);
			const size = data.byteLength;

			const served = options.range ? resolveRange(options.range, size) : null;
			const bytes = served
				? data.subarray(served.offset, served.offset + served.length)
				: data;

			return {
				body: toByteStream(bytes),
				contentType,
				size,
				...(lastModified ? { lastModified } : {}),
				...(served ? { range: served } : {}),
			};
		} catch (error) {
			if (error instanceof EmDashStorageError) throw error;
			throw new EmDashStorageError(
				`Failed to download file: ${key}`,
				"DOWNLOAD_FAILED",
				error,
			);
		}
	}

	async delete(key: string): Promise<void> {
		try {
			await this.kv.delete(this.storageKey(key));
		} catch (error) {
			throw new EmDashStorageError(`Failed to delete file: ${key}`, "DELETE_FAILED", error);
		}
	}

	async exists(key: string): Promise<boolean> {
		try {
			const stream = await this.kv.get(this.storageKey(key), { type: "stream" });
			if (!stream) return false;
			await stream.cancel().catch(() => undefined);
			return true;
		} catch (error) {
			throw new EmDashStorageError(
				`Failed to check file existence: ${key}`,
				"HEAD_FAILED",
				error,
			);
		}
	}

	async list(options: ListOptions = {}): Promise<ListResult> {
		try {
			const prefix = typeof options.prefix === "string" ? options.prefix : "";
			const response = await this.kv.list({
				prefix: this.storageKey(prefix),
				...(options.limit !== undefined ? { limit: options.limit } : {}),
				...(options.cursor ? { cursor: options.cursor } : {}),
			});

			return {
				files: response.keys.map((item) => {
					const meta = (item.metadata ?? {}) as StoredMediaMetadata;
					return {
						key: item.name.startsWith(STORAGE_PREFIX)
							? item.name.slice(STORAGE_PREFIX.length)
							: item.name,
						size: typeof meta.size === "number" ? meta.size : 0,
						lastModified: parseLastModified(meta.lastModified) ?? new Date(0),
					};
				}),
				nextCursor: response.list_complete ? undefined : response.cursor,
			};
		} catch (error) {
			throw new EmDashStorageError("Failed to list files", "LIST_FAILED", error);
		}
	}

	async getSignedUploadUrl(_options: SignedUploadOptions): Promise<SignedUploadUrl> {
		throw new EmDashStorageError(
			"KV storage does not support pre-signed upload URLs. Uploads go through the Worker.",
			"NOT_SUPPORTED",
		);
	}

	getPublicUrl(key: string): string {
		if (this.publicUrl) {
			return `${this.publicUrl.replace(TRAILING_SLASH_REGEX, "")}/${key}`;
		}
		return `/_emdash/api/media/file/${key}`;
	}
}

/**
 * Create KV storage adapter (called by EmDash at runtime).
 */
export function createStorage(config: Record<string, unknown>): Storage {
	const binding = typeof config.binding === "string" ? config.binding : "";
	const publicUrl = typeof config.publicUrl === "string" ? config.publicUrl : undefined;

	if (!binding) {
		throw new EmDashStorageError("KV binding name is required in storage config.", "BINDING_NOT_FOUND");
	}

	const kv = (env as unknown as Record<string, unknown>)[binding] as KvNamespaceLike | undefined;
	if (!kv || typeof kv.getWithMetadata !== "function" || typeof kv.put !== "function") {
		throw new EmDashStorageError(
			`KV binding "${binding}" not found. Add "${binding}: bindings.kv()" under worker.env in cloudflare.config.ts.`,
			"BINDING_NOT_FOUND",
		);
	}

	return new KvStorage(kv, publicUrl);
}
