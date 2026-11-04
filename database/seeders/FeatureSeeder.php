<?php

namespace Database\Seeders;

use App\Models\Feature;
use Illuminate\Database\Seeder;

class FeatureSeeder extends Seeder
{
    public function run(): void
    {
        $features = [
            [
                'title' => 'Pelopor di Batam',
                'description' => 'Sekolah berkuda pertama di kawasan Kepulauan Riau dengan pengalaman bertahun-tahun',
                'icon' => '🏆',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Instruktur Profesional',
                'description' => 'Didampingi oleh pelatih berpengalaman yang ramah dan sabar untuk semua tingkatan',
                'icon' => '👨‍🏫',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Lokasi Premium',
                'description' => 'Berkuda di tepi pantai dengan pemandangan eksotis di kawasan wisata Golden City',
                'icon' => '🌊',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($features as $feature) {
            Feature::create($feature);
        }
    }
}
