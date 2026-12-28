import cloudflare from "@astrojs/cloudflare";
import react from "@astrojs/react";
import tailwindcss from "@tailwindcss/vite";
import { d1 } from "@emdash-cms/cloudflare";
import { defineConfig } from "astro/config";
import emdash from "emdash/astro";

export default defineConfig({
	output: "server",
	adapter: cloudflare(),
	image: {
		layout: "constrained",
		responsiveStyles: true,
	},
	integrations: [
		react(),
		emdash({
			database: d1({ binding: "DB", session: "auto", coalesce: true }),
			// Production hanya memeriksa status migrasi (fail-closed 503); migrasi
			// dijalankan dari CLI lewat `npx emdash migrate`. Di dev tetap otomatis.
			migrations: { runtime: "check", dev: "auto" },
			// Workers KV media storage (src/storage/kv.ts) — avoids R2's payment-method requirement.
			storage: {
				entrypoint: "/src/storage/kv.ts",
				config: { binding: "MEDIA_KV" },
			},
		}),
	],
	vite: {
		plugins: [tailwindcss()],
	},
	devToolbar: { enabled: false },
});
