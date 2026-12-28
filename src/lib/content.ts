import { getEmDashCollection } from "emdash";

export interface MediaImage {
	id: string;
	src?: string;
	alt?: string;
	width?: number;
	height?: number;
	[key: string]: unknown;
}

export type ImageValue = MediaImage | string | null | undefined;

export interface ContentEntry<T> {
	id: string;
	data: T;
}

export interface SiteSettings {
	company_name: string;
	company_tagline: string;
	company_description: string;
	company_about: string;
	company_experience: string;
	address: string;
	phone: string;
	whatsapp: string;
	email: string;
	operating_hours: string;
	instagram: string;
	instagram_handle: string;
	vision: string;
	mission_1: string;
	mission_2: string;
	mission_3: string;
	mission_4: string;
	home_services_title: string;
	home_services_subtitle: string;
	home_gallery_title: string;
	home_gallery_subtitle: string;
	home_testimonial_title: string;
	home_testimonial_subtitle: string;
	about_facilities_title: string;
	about_facilities_subtitle: string;
	about_tips_title: string;
	about_tips_subtitle: string;
	services_title: string;
	services_subtitle: string;
	services_facilities_title: string;
	services_facilities_subtitle: string;
	gallery_title: string;
	gallery_subtitle: string;
	gallery_instagram_title: string;
	gallery_instagram_subtitle: string;
	contact_title: string;
	contact_subtitle: string;
	contact_success_message: string;
}

export const defaultSettings: SiteSettings = {
	company_name: "Golden Horse Batam",
	company_tagline: "Sekolah Berkuda Pertama di Batam",
	company_description:
		"Golden Horse Batam adalah sekolah berkuda (equestrian club) pertama di kawasan Batam yang menawarkan pengalaman berkuda bagi berbagai kalangan, mulai dari anak-anak hingga dewasa, pemula hingga profesional.",
	company_about:
		"Golden Horse Batam adalah sekolah berkuda (equestrian club) pertama di kawasan Batam yang menawarkan pengalaman berkuda bagi berbagai kalangan, mulai dari anak-anak hingga dewasa, pemula hingga profesional. Berlokasi di Next Level - Golden City, Bengkong, Batam, kami berada di kawasan wisata terpadu yang memiliki berbagai atraksi menarik lainnya. Dengan instruktur profesional yang berpengalaman, kami siap memberikan pelatihan berkuda yang aman dan menyenangkan untuk semua tingkatan kemampuan.",
	company_experience: "5+",
	address: "Next Level - Golden City, Kecamatan Bengkong, Kota Batam, Kepulauan Riau",
	phone: "+62 853 6428 6984",
	whatsapp: "6285364286984",
	email: "",
	operating_hours: "09.00 - 18.00 WIB",
	instagram: "https://www.instagram.com/goldenhorsebtm/",
	instagram_handle: "@goldenhorsebtm",
	vision:
		"Menjadi pusat equestrian terkemuka di Kepulauan Riau yang memberikan pengalaman berkuda terbaik dan membangun komunitas pecinta kuda yang solid.",
	mission_1: "Menyediakan fasilitas berkuda berkualitas tinggi",
	mission_2: "Memberikan instruksi profesional untuk semua usia",
	mission_3: "Mengembangkan wisata edukasi berkuda di Batam",
	mission_4: "Membina hubungan jangka panjang dengan pengunjung",
	home_services_title: "Layanan Kami",
	home_services_subtitle: "Pilih paket yang sesuai dengan kebutuhan Anda",
	home_gallery_title: "Galeri Kami",
	home_gallery_subtitle: "Momen-momen indah bersama Golden Horse",
	home_testimonial_title: "Apa Kata Mereka?",
	home_testimonial_subtitle: "Testimoni dari pengunjung yang puas",
	about_facilities_title: "Fasilitas Kami",
	about_facilities_subtitle: "Fasilitas lengkap untuk pengalaman berkuda terbaik",
	about_tips_title: "Tips untuk Pemula",
	about_tips_subtitle: "Persiapan sebelum berkuda",
	services_title: "Layanan Kami",
	services_subtitle: "Pilih paket yang sesuai dengan kebutuhan Anda",
	services_facilities_title: "Fasilitas Termasuk",
	services_facilities_subtitle: "Semua layanan kami sudah termasuk:",
	gallery_title: "Galeri Kami",
	gallery_subtitle: "Momen-momen indah bersama Golden Horse",
	gallery_instagram_title: "Follow Instagram Kami",
	gallery_instagram_subtitle: "Dapatkan update foto dan video terbaru",
	contact_title: "Hubungi Kami",
	contact_subtitle: "Kami siap membantu Anda",
	contact_success_message: "Pesan berhasil dikirim!",
};

export interface HeroData {
	badge?: string;
	title?: string;
	description?: string;
	image?: ImageValue;
	primary_button_text?: string;
	primary_button_url?: string;
	secondary_button_text?: string;
	secondary_button_url?: string;
	is_active?: boolean;
	sort_order?: number;
}

export interface ServiceData {
	name: string;
	description: string;
	price?: number | string | null;
	price_note?: string | null;
	icon?: string | null;
	image?: ImageValue;
	is_active?: boolean;
	sort_order?: number;
}

export interface GalleryData {
	title: string;
	image?: ImageValue;
	category?: string;
	sort_order?: number;
}

export interface TestimonialData {
	visitor_name: string;
	content: string;
	rating?: number;
	is_active?: boolean;
	sort_order?: number;
}

export interface FacilityData {
	title: string;
	description: string;
	icon?: string | null;
	is_active?: boolean;
	sort_order?: number;
}

export interface TipData {
	title: string;
	description: string;
	icon?: string | null;
	is_active?: boolean;
	sort_order?: number;
}

export interface FeatureData {
	title: string;
	description: string;
	icon?: string | null;
	is_active?: boolean;
	sort_order?: number;
}

export interface CtaData {
	title: string;
	description?: string;
	button_text?: string;
	button_url?: string;
	bg_color?: string;
	is_active?: boolean;
	sort_order?: number;
}

type QueryFn = (
	slug: string,
	options?: Record<string, unknown>,
) => Promise<{ entries?: unknown; cacheHint?: unknown }>;

const query = getEmDashCollection as unknown as QueryFn;

export async function getCollectionEntries<T>(
	slug: string,
	options: Record<string, unknown> = {},
): Promise<{ entries: ContentEntry<T>[]; cacheHint: unknown }> {
	try {
		const result = await query(slug, { limit: 100, ...options });
		return {
			entries: (result.entries ?? []) as ContentEntry<T>[],
			cacheHint: result.cacheHint,
		};
	} catch (error) {
		console.error(`[content] Failed to load collection "${slug}":`, error);
		return { entries: [], cacheHint: undefined };
	}
}

export function isEntryActive(data: { is_active?: boolean | number }): boolean {
	return data.is_active !== false && data.is_active !== 0;
}

export function activeSorted<T extends { is_active?: boolean | number; sort_order?: number | null }>(
	entries: ContentEntry<T>[],
): ContentEntry<T>[] {
	return entries
		.filter((entry) => isEntryActive(entry.data))
		.sort((a, b) => (Number(a.data.sort_order) || 0) - (Number(b.data.sort_order) || 0));
}

export async function getSiteSettingsData(): Promise<{
	settings: SiteSettings;
	cacheHint: unknown;
}> {
	const { entries, cacheHint } = await getCollectionEntries<Partial<SiteSettings>>(
		"site_settings",
		{ limit: 1 },
	);
	const data = (entries[0]?.data ?? {}) as Record<string, unknown>;
	const settings = { ...defaultSettings };
	for (const key of Object.keys(defaultSettings) as (keyof SiteSettings)[]) {
		const value = data[key];
		if (typeof value === "string") settings[key] = value;
	}
	return { settings, cacheHint };
}

export async function getActiveCollection<T extends { is_active?: boolean | number; sort_order?: number | null }>(
	slug: string,
): Promise<{ entries: ContentEntry<T>[]; cacheHint: unknown }> {
	const { entries, cacheHint } = await getCollectionEntries<T>(slug, { limit: 100 });
	return { entries: activeSorted(entries), cacheHint };
}

export interface MenuItem {
	label: string;
	url: string;
	target?: string | null;
}

export const defaultMenuItems: MenuItem[] = [
	{ label: "Beranda", url: "/" },
	{ label: "Tentang", url: "/about" },
	{ label: "Layanan", url: "/services" },
	{ label: "Galeri", url: "/gallery" },
	{ label: "Kontak", url: "/contact" },
];
