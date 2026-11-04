<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'visitor_name' => 'Rina Sari',
                'content' => 'Pengalaman yang luar biasa! Anak-anak sangat senang bisa belajar berkuda dengan instruktur yang ramah dan sabar. Pasti akan kembali lagi.',
                'rating' => 5,
                'is_active' => true,
            ],
            [
                'visitor_name' => 'Ahmad Fauzi',
                'content' => 'Tempat yang sempurna untuk foto pre-wedding! Pemandangannya indah dan kuda-kudanya terawat dengan baik. Hasil fotonya luar biasa.',
                'rating' => 5,
                'is_active' => true,
            ],
            [
                'visitor_name' => 'Maya Putri',
                'content' => 'Sebagai pemula, saya merasa sangat aman dan nyaman. Instruktur menjelaskan semuanya dengan jelas dan detail. Sangat recommended!',
                'rating' => 5,
                'is_active' => true,
            ],
            [
                'visitor_name' => 'Budi Santoso',
                'content' => 'Anak saya sangat antusias mengikuti program sekolah berkuda. Instruktur yang sabar dan fasilitas yang memadai membuat kami puas.',
                'rating' => 5,
                'is_active' => true,
            ],
            [
                'visitor_name' => 'Sarah Johnson',
                'content' => 'Amazing experience! The instructors were very professional and patient. The beach scenery is breathtaking. Highly recommend for tourists!',
                'rating' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }
    }
}
