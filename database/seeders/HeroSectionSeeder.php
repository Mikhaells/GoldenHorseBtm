<?php

namespace Database\Seeders;

use App\Models\HeroSection;
use Illuminate\Database\Seeder;

class HeroSectionSeeder extends Seeder
{
    public function run(): void
    {
        HeroSection::create([
            'badge' => '🐴 Sekolah Berkuda Pertama di Batam',
            'title' => 'Rasakan Pengalaman Berkuda yang Tak Terlupakan',
            'description' => 'Dari anak-anak hingga dewasa, pemula hingga profesional. Temukan keindahan berkuda di tepi pantai Batam bersama Golden Horse.',
            'image_url' => 'https://images.unsplash.com/photo-1553284965-83fd3e82fa5a?w=1920',
            'primary_button_text' => 'Booking Sekarang',
            'primary_button_url' => 'https://wa.me/6285364286984',
            'secondary_button_text' => 'Lihat Layanan',
            'secondary_button_url' => '/services',
            'is_active' => true,
        ]);
    }
}
