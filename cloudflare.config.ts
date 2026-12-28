import { bindings, defineConfig, exports, triggers } from "cf/config";

export default defineConfig({
	worker: {
		name: "golden-horse-batam",
		compatibilityDate: "2026-08-20",
		compatibilityFlags: ["nodejs_compat"],
		entrypoint: "./src/worker.ts",
		// Site imports/exports need Workers Paid; media hashing during seeding also
		// benefits from a higher CPU limit. Uncomment after upgrading to Workers Paid.
		// limits: {
		// 	cpuMs: 300000,
		// },
		triggers: [
			triggers.scheduled({
				schedule: "* * * * *",
			}),
		],
		env: {
			DB: bindings.d1({
				id: "9b9bf85c-be37-4ad8-a5df-02960a388524",
			}),
			// Media storage uses a Workers KV namespace (free plan, no payment method)
			// instead of R2, via the custom adapter in src/storage/kv.ts.
			// IDs are the provisioned production namespaces in this Cloudflare account.
			// On a different account, remove the IDs and let `cf deploy` provision them.
			MEDIA_KV: bindings.kv({ id: "4a54c4a86656409e8fe6e37d98a93850" }),
			// Astro sessions KV (same namespace the adapter would otherwise add implicitly).
			SESSION: bindings.kv({ id: "29fc4d5ad98b446eb5d6fa4f25093bf4" }),
			EMDASH_ROOMS: bindings.durableObject({
				worker: "golden-horse-batam",
				exportName: "EmDashRoom",
			}),
			// Sandboxed plugins require Worker Loader, available on Workers paid plans. Uncomment to enable:
			// LOADER: bindings.workerLoader(),
		},
		exports: {
			EmDashRoom: exports.durableObject({
				storage: "sqlite",
			}),
		},
	},
});
