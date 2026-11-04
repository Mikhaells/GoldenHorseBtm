<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Wisata Berkuda',
                'description' => 'Nikmati pengalaman berkuda 2 putaran di area pantai yang instagramable. Cocok untuk wisatawan dan masyarakat Batam. Ditemani oleh instruktur profesional yang siap membantu Anda.',
                'price' => '100000',
                'is_active' => true,
            ],
            [
                'name' => 'Sekolah Anak',
                'description' => 'Program khusus anak-anak dengan 4 kali pertemuan per bulan. Cocok untuk anak-anak yang ingin belajar berkuda lebih intensif. Dilengkapi dengan instruktur khusus anak yang sabar dan berpengalaman.',
                'price' => '500000',
                'price_note' => 'per bulan',
                'is_active' => true,
            ],
            [
                'name' => 'Sesi Fotografi',
                'description' => 'Abadikan momen berkuda dengan latar pemandangan yang instagramable. Cocok untuk pre-wedding, konten kreator, atau sekadar mengabadikan momen berharga Anda.',
                'price' => '0',
                'price_note' => 'Variatif',
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
