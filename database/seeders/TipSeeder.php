<?php

namespace Database\Seeders;

use App\Models\Tip;
use Illuminate\Database\Seeder;

class TipSeeder extends Seeder
{
    public function run(): void
    {
        $tips = [
            [
                'title' => 'Pakaian yang Tepat',
                'description' => 'Gunakan celana panjang yang elastis dan nyaman untuk bergerak bebas',
                'icon' => '👕',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Pemanasan',
                'description' => 'Biasanya akan dilatih menggunakan "kuda besi" terlebih dahulu untuk latihan keseimbangan',
                'icon' => '🔥',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Posisi Tubuh',
                'description' => 'Jaga punggung tetap tegak, bahu rileks, dan pandangan ke depan',
                'icon' => '🧍',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Pendampingan',
                'description' => 'Akan ada instruktur dan pendamping yang memandu selama sesi',
                'icon' => '👥',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($tips as $tip) {
            Tip::create($tip);
        }
    }
}
