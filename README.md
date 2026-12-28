# Golden Horse Batam — Astro + EmDash

Situs resmi **Golden Horse Batam** (sekolah berkuda pertama di Batam), dibangun ulang dari Laravel + Filament ke:

- **Astro 7.5** (`output: "server"`)
- **EmDash 1.8** CMS (`/_emdash/admin/`)
- **Tailwind CSS 4**
- **Cloudflare Workers + D1 + KV** (`@astrojs/cloudflare`)

## Halaman

| Route | Keterangan |
|---|---|
| `/` | Beranda (hero, 3 layanan, 3 galeri, 3 testimoni, CTA) |
| `/about` | Tentang Kami (profil, visi & misi, fasilitas, tips, CTA) |
| `/services` | Layanan (semua layanan + fasilitas + CTA) |
| `/gallery` | Galeri foto + link Instagram |
| `/contact` | Kontak (info kontak, peta, formulir) |
| `POST /api/contact` | Simpan pesan ke tabel D1 `contacts` |
| `/_emdash/admin/` | Admin CMS EmDash |

## Struktur Konten (EmDash)

Schema + konten awal ada di `seed/seed.json` dengan 9 koleksi:

- `site_settings` (single entry): identitas, kontak, visi/misi, judul-judul section
- `hero_sections`, `services`, `galleries`, `testimonials`, `facilities`, `tips`, `features`, `cta_sections`
- Menu utama (`primary`): Beranda, Tentang, Layanan, Galeri, Kontak

Gambar seed ada di `seed/media/` (`hero/hero-berkuda.jpg` + 5 foto galeri). File gambar di-inline ke bundle worker saat build sehingga seeding konten di production tetap bekerja tanpa akses filesystem.

## Development Lokal

```bash
npm install
npm run dev
```

Buka `http://localhost:4321`. Saat pertama kali dijalankan, EmDash otomatis membuat schema. Untuk mengisi konten contoh + media + akun admin lokal, buka URL dev bypass yang tercetak di terminal:

```
http://localhost:4321/_emdash/api/setup/dev-bypass?redirect=/_emdash/admin
```

atau jalankan `curl -X POST http://localhost:4321/_emdash/api/setup/dev-bypass`.

> Catatan: auto-seed runtime hanya menerapkan schema/struktur. Konten (`seed.content`) dan media diterapkan oleh dev bypass di lokal atau oleh setup wizard di production (pilih **Sample content**).

Perintah lain:

```bash
npm run typecheck   # astro check
npm run build       # build worker ke .cloudflare/output
npm run deploy      # build + cf deploy --prebuilt
```

## Formulir Kontak

`POST /api/contact`:

- Validasi: `name` wajib (maks 255), `email` wajib + format email (maks 255), `phone` opsional (maks 20), `subject` opsional (maks 255), `message` wajib.
- Progressive enhancement: dengan JavaScript memakai `fetch` JSON (error inline); tanpa JavaScript memakai POST biasa dan redirect 303 ke `/contact?sent=1`.
- Pesan sukses default: `Pesan berhasil dikirim!` (bisa diubah lewat `contact_success_message` di `site_settings`).
- Honeypot `_hp` (tersembunyi): jika terisi, request dianggap sukses tanpa disimpan.
- Tabel D1 `contacts` dibuat otomatis (`CREATE TABLE IF NOT EXISTS`) saat pengiriman pertama.
- **Cloudflare Turnstile** (opsional): set `PUBLIC_TURNSTILE_SITE_KEY` untuk menampilkan widget dan `TURNSTILE_SECRET_KEY` untuk verifikasi server.
- **Notifikasi email via Resend** (opsional): set `RESEND_API_KEY`, `CONTACT_NOTIFICATION_EMAIL`, dan `CONTACT_FROM_EMAIL` (default `Golden Horse Batam <onboarding@resend.dev>`). Kegagalan kirim email tidak menggagalkan penyimpanan pesan.

## Environment Variables / Secrets

Salin `.env.example` menjadi `.env` untuk lokal. Untuk production, nilai di `.env` bisa diunggah sebagai secret Worker atau diisi lewat dashboard Cloudflare (Workers & Pages → `golden-horse-batam` → Settings → Variables and Secrets). Semua variabel dibaca saat runtime (SSR), jadi perubahan cukup redeploy tanpa ubah kode.

| Nama | Wajib | Keterangan |
|---|---|---|
| `EMDASH_ENCRYPTION_KEY` | Ya | Kunci enkripsi EmDash (`npx emdash secrets generate`) |
| `PUBLIC_TURNSTILE_SITE_KEY` | Opsional | Site key Turnstile |
| `TURNSTILE_SECRET_KEY` | Opsional | Secret key Turnstile |
| `RESEND_API_KEY` | Opsional | API key Resend |
| `CONTACT_NOTIFICATION_EMAIL` | Opsional | Email tujuan notifikasi |
| `CONTACT_FROM_EMAIL` | Opsional | Alamat pengirim terverifikasi Resend |

## Deploy ke Cloudflare

Resource didefinisikan di `cloudflare.config.ts`: Worker `golden-horse-batam`, D1 `golden-horse-batam` (database), KV `MEDIA_KV` (penyimpanan media lewat adapter `src/storage/kv.ts`), Durable Object `EmDashRoom`, KV `SESSION`, dan binding `IMAGES`. Cron trigger `* * * * *` menjalankan tugas terjadwal EmDash.

> **Kenapa KV, bukan R2?** Mengaktifkan R2 di Cloudflare memerlukan langganan dengan kartu kredit/PayPal meskipun pemakaian masih di free tier. Workers KV tidak memerlukan metode pembayaran, jadi media (gambar hero, galeri, upload admin) disimpan di KV. Free tier KV: 1 GB storage, 100.000 reads/hari, 1.000 writes/hari, nilai maksimal 25 MiB per objek.
>
> **Catatan ID resource:** `cloudflare.config.ts` sudah berisi ID D1 (`DB`) dan kedua KV namespace untuk akun Cloudflare proyek ini, karena `emdash migrate` membutuhkan UUID D1 produksi secara eksplisit. Untuk akun Cloudflare lain (atau setelah resource dihapus), kosongkan/hapus `id` pada binding agar `cf deploy` membuat resource baru secara otomatis, lalu salin ID barunya ke config.

```bash
# 1. Login ke Cloudflare (butuh akun gratis; browser akan terbuka)
npx cf auth login

# 2. Build + deploy sekaligus unggah secret dari .env
npm run deploy -- --secrets-file .env
```

Deploy (`cf deploy --prebuilt`, opsi `--provision` aktif otomatis) menyambungkan resource di akun Anda: D1 `golden-horse-batam`, KV `MEDIA_KV` dan `SESSION`, Durable Object `EmDashRoom`, dan Worker `golden-horse-batam`. URL `https://golden-horse-batam.rgmlbbvga.workers.dev` akan tercetak setelah deploy selesai.

Jika nanti menambah/mengubah secret (mis. Turnstile/Resend), perbarui `.env` lalu jalankan lagi `npm run deploy -- --secrets-file .env`, atau isi langsung di dashboard.

### Migrasi database (setelah build / update EmDash)

Runtime Worker disetel ke `migrations: { runtime: "check", dev: "auto" }` di `astro.config.mjs`: di production Worker **tidak** mencoba menjalankan migrasi saat request (di Workers Free, migrasi di dalam request bisa terputus di tengah jalan dan meninggalkan lock), melainkan mengembalikan 503 sampai migrasi diterapkan dari CLI. `.emdash/migrations.json` dibuat oleh `npm run build`.

Migrasi butuh `CLOUDFLARE_ACCOUNT_ID` dan `CLOUDFLARE_API_TOKEN` dengan izin **D1 Edit** (token OAuth `cf auth login` tidak dibaca otomatis oleh perintah ini):

```powershell
# PowerShell — sekali per shell
$env:CLOUDFLARE_ACCOUNT_ID = "<account-id>"
$env:CLOUDFLARE_API_TOKEN = "<api-token-d1-edit>"

npx emdash migrate --status --cloudflare-config cloudflare.config.ts
npx emdash migrate --cloudflare-config cloudflare.config.ts
npx emdash migrate --check --cloudflare-config cloudflare.config.ts
```

Jika lock migrasi tertinggal (mis. proses terhenti) dan dipastikan tidak ada migrasi lain berjalan, lihat ID lock di `--status` lalu jalankan `npx emdash migrate --cloudflare-config cloudflare.config.ts --take-over-lock <id-lock>`. **Status proyek ini:** seluruh 101 migrasi inti EmDash sudah diterapkan ke D1 produksi.

### Free tier vs Paid

Konfigurasi sudah disetel agar bisa jalan di **Cloudflare Workers Free** (fitur khusus Paid di `cloudflare.config.ts` sengaja dikomentari):

- Workers Free: 100.000 request/hari, CPU 10 ms/request, memori 128 MB, bundle maks 64 MiB (bundle saat ini ±12 MB), cron trigger minimal 1 menit.
- D1 Free: 5 juta rows read/hari, 100.000 rows write/hari; KV Free: 1 GB storage, 100.000 reads/hari, 1.000 writes/hari; Durable Object SQLite tersedia di Free. Tidak ada R2 yang dipakai.
- Upload media admin lewat Worker (KV tidak mendukung signed upload URL); perubahan media di KV bisa butuh hingga ±60 detik untuk konsisten di semua lokasi (eventual consistency).
- Risiko utama di Free: batas **CPU 10 ms**. Render SSR EmDash, setup wizard/seeding, atau panel admin bisa melebihi batas ini (error `1102: Worker exceeded CPU time limit`). Jika itu terjadi, upgrade ke **Workers Paid** ($5/bulan), lalu buka komentar `limits: { cpuMs: 300000 }` di `cloudflare.config.ts` (dan `LOADER` bila memakai plugin sandbox).

### Seeding konten di production (sekali saja)

**Status proyek ini:** konten contoh (9 koleksi, 6 gambar di KV `MEDIA_KV`) sudah di-seed ke D1 + KV production lewat `POST /_emdash/api/setup`. Yang tersisa hanya membuat akun admin pertama (passkey) lewat browser:

1. Buka `https://golden-horse-batam.rgmlbbvga.workers.dev/_emdash/admin` (diarahkan ke halaman setup).
2. Isi **Site Title** `Golden Horse Batam` dan **Tagline** `Sekolah Berkuda Pertama di Batam`, biarkan **Sample content** terpilih, lalu lanjutkan (seed idempoten; karena konten sudah ada, langkah ini cepat selesai).
3. Buat akun admin dan daftarkan **passkey** (Windows Hello/fingerprint/HP) di browser, lalu login.

Untuk deployment baru di akun lain, wizard yang sama akan menerapkan schema, konten (`hero`, layanan, galeri, testimoni, fasilitas, tips, CTA), menu, dan 6 gambar dari `seed/media/` ke D1 + KV `MEDIA_KV` (beberapa request sampai `seedComplete: true`). Alternatif headless sebelum setup selesai: panggil `POST https://<domain-anda>/_emdash/api/setup` berulang kali dengan body JSON `{"title":"Golden Horse Batam","tagline":"Sekolah Berkuda Pertama di Batam","includeContent":true}` sampai respons berisi `"seedComplete": true`.

Setelah setup selesai, semua konten dapat dikelola lewat `/_emdash/admin/`.
