<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'title' => 'Instruktur Profesional',
                'description' => 'Pelatih berpengalaman yang ramah dan sabar',
                'icon' => '👨‍🏫',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Kuda Terawat',
                'description' => 'Kuda-kuda dalam kondisi sehat dan terawat',
                'icon' => '🏇',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Area Terbuka',
                'description' => 'Area luas dengan pemandangan alam',
                'icon' => '🏖️',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Lokasi Strategis',
                'description' => 'Di kawasan wisata Golden City',
                'icon' => '📍',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::create($facility);
        }
    }
}
