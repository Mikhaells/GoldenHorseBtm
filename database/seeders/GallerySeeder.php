<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $galleries = [
            [
                'title' => 'Berkuda di Pantai',
                'image_path' => 'https://images.unsplash.com/photo-1551884831-bbf3cdc6469e?w=800',
                'category' => 'activity',
                'sort_order' => 1,
            ],
            [
                'title' => 'Kuda Golden Horse',
                'image_path' => 'https://images.unsplash.com/photo-1553284965-83fd3e82fa5a?w=600',
                'category' => 'horse',
                'sort_order' => 2,
            ],
            [
                'title' => 'Pemandangan Pantai',
                'image_path' => 'https://images.unsplash.com/photo-1508164808890-0168ddb8d6d6?w=600',
                'category' => 'scenery',
                'sort_order' => 3,
            ],
            [
                'title' => 'Kandang Kuda',
                'image_path' => 'https://images.unsplash.com/photo-1558618666-fcd25c85f82e?w=600',
                'category' => 'facility',
                'sort_order' => 4,
            ],
            [
                'title' => 'Sesi Pelatihan',
                'image_path' => 'https://images.unsplash.com/photo-1460134583874-e0e4e0e66e95?w=600',
                'category' => 'activity',
                'sort_order' => 5,
            ],
            [
                'title' => 'Kuda Berlari',
                'image_path' => 'https://images.unsplash.com/photo-1494825514311-0f6d2333f32f?w=600',
                'category' => 'horse',
                'sort_order' => 6,
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::create($gallery);
        }
    }
}
