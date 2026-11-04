<?php

namespace Database\Seeders;

use App\Models\CtaSection;
use Illuminate\Database\Seeder;

class CtaSectionSeeder extends Seeder
{
    public function run(): void
    {
        $ctaSections = [
            [
                'title' => 'Siap Merasakan Pengalaman Berkuda?',
                'description' => 'Hubungi kami sekarang untuk reservasi atau informasi lebih lanjut',
                'button_text' => '💬 Chat WhatsApp',
                'button_url' => 'https://wa.me/6285364286984',
                'bg_color' => 'amber',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Siap Bergabung?',
                'description' => 'Jadilah bagian dari komunitas pecinta kuda di Batam',
                'button_text' => '💬 Hubungi Kami Sekarang',
                'button_url' => 'https://wa.me/6285364286984',
                'bg_color' => 'amber',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Masih Punya Pertanyaan?',
                'description' => 'Hubungi kami langsung untuk informasi lebih lanjut',
                'button_text' => '💬 Chat WhatsApp Kami',
                'button_url' => 'https://wa.me/6285364286984',
                'bg_color' => 'amber',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($ctaSections as $cta) {
            CtaSection::create($cta);
        }
    }
}
