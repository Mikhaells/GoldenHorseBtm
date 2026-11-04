<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Company Info
            ['key' => 'company_name', 'value' => 'Golden Horse Batam', 'type' => 'text'],
            ['key' => 'company_tagline', 'value' => 'Sekolah Berkuda Pertama di Batam', 'type' => 'text'],
            ['key' => 'company_description', 'value' => 'Golden Horse Batam adalah sekolah berkuda (equestrian club) pertama di kawasan Batam yang menawarkan pengalaman berkuda bagi berbagai kalangan, mulai dari anak-anak hingga dewasa, pemula hingga profesional.', 'type' => 'textarea'],
            ['key' => 'company_about', 'value' => 'Golden Horse Batam adalah sekolah berkuda (equestrian club) pertama di kawasan Batam yang menawarkan pengalaman berkuda bagi berbagai kalangan, mulai dari anak-anak hingga dewasa, pemula hingga profesional. Berlokasi di Next Level - Golden City, Bengkong, Batam, kami berada di kawasan wisata terpadu yang memiliki berbagai atraksi menarik lainnya. Dengan instruktur profesional yang berpengalaman, kami siap memberikan pelatihan berkuda yang aman dan menyenangkan untuk semua tingkatan kemampuan.', 'type' => 'textarea'],
            ['key' => 'company_experience', 'value' => '5+', 'type' => 'text'],

            // Contact Info
            ['key' => 'address', 'value' => 'Next Level - Golden City, Kecamatan Bengkong, Kota Batam, Kepulauan Riau', 'type' => 'textarea'],
            ['key' => 'phone', 'value' => '+62 853 6428 6984', 'type' => 'text'],
            ['key' => 'whatsapp', 'value' => '6285364286984', 'type' => 'text'],
            ['key' => 'email', 'value' => '', 'type' => 'text'],
            ['key' => 'operating_hours', 'value' => '09.00 - 18.00 WIB', 'type' => 'text'],

            // Social Media
            ['key' => 'instagram', 'value' => 'https://www.instagram.com/goldenhorsebtm/', 'type' => 'text'],
            ['key' => 'instagram_handle', 'value' => '@goldenhorsebtm', 'type' => 'text'],

            // Vision & Mission
            ['key' => 'vision', 'value' => 'Menjadi pusat equestrian terkemuka di Kepulauan Riau yang memberikan pengalaman berkuda terbaik dan membangun komunitas pecinta kuda yang solid.', 'type' => 'textarea'],
            ['key' => 'mission_1', 'value' => 'Menyediakan fasilitas berkuda berkualitas tinggi', 'type' => 'text'],
            ['key' => 'mission_2', 'value' => 'Memberikan instruksi profesional untuk semua usia', 'type' => 'text'],
            ['key' => 'mission_3', 'value' => 'Mengembangkan wisata edukasi berkuda di Batam', 'type' => 'text'],
            ['key' => 'mission_4', 'value' => 'Membina hubungan jangka panjang dengan pengunjung', 'type' => 'text'],

            // Home Page
            ['key' => 'home_services_title', 'value' => 'Layanan Kami', 'type' => 'text'],
            ['key' => 'home_services_subtitle', 'value' => 'Pilih paket yang sesuai dengan kebutuhan Anda', 'type' => 'text'],
            ['key' => 'home_gallery_title', 'value' => 'Galeri Kami', 'type' => 'text'],
            ['key' => 'home_gallery_subtitle', 'value' => 'Momen-momen indah bersama Golden Horse', 'type' => 'text'],
            ['key' => 'home_testimonial_title', 'value' => 'Apa Kata Mereka?', 'type' => 'text'],
            ['key' => 'home_testimonial_subtitle', 'value' => 'Testimoni dari pengunjung yang puas', 'type' => 'text'],

            // About Page
            ['key' => 'about_facilities_title', 'value' => 'Fasilitas Kami', 'type' => 'text'],
            ['key' => 'about_facilities_subtitle', 'value' => 'Fasilitas lengkap untuk pengalaman berkuda terbaik', 'type' => 'text'],
            ['key' => 'about_tips_title', 'value' => 'Tips untuk Pemula', 'type' => 'text'],
            ['key' => 'about_tips_subtitle', 'value' => 'Persiapan sebelum berkuda', 'type' => 'text'],

            // Services Page
            ['key' => 'services_title', 'value' => 'Layanan Kami', 'type' => 'text'],
            ['key' => 'services_subtitle', 'value' => 'Pilih paket yang sesuai dengan kebutuhan Anda', 'type' => 'text'],
            ['key' => 'services_facilities_title', 'value' => 'Fasilitas Termasuk', 'type' => 'text'],
            ['key' => 'services_facilities_subtitle', 'value' => 'Semua layanan kami sudah termasuk:', 'type' => 'text'],

            // Gallery Page
            ['key' => 'gallery_title', 'value' => 'Galeri Kami', 'type' => 'text'],
            ['key' => 'gallery_subtitle', 'value' => 'Momen-momen indah bersama Golden Horse', 'type' => 'text'],
            ['key' => 'gallery_instagram_title', 'value' => 'Follow Instagram Kami', 'type' => 'text'],
            ['key' => 'gallery_instagram_subtitle', 'value' => 'Dapatkan update foto dan video terbaru', 'type' => 'text'],

            // Contact Page
            ['key' => 'contact_title', 'value' => 'Hubungi Kami', 'type' => 'text'],
            ['key' => 'contact_subtitle', 'value' => 'Kami siap membantu Anda', 'type' => 'text'],
            ['key' => 'contact_success_message', 'value' => 'Pesan berhasil dikirim!', 'type' => 'text'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
