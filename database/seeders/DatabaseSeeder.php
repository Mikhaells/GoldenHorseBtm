<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            SettingSeeder::class,
            FeatureSeeder::class,
            FacilitySeeder::class,
            TipSeeder::class,
            ServiceSeeder::class,
            GallerySeeder::class,
            TestimonialSeeder::class,
            HeroSectionSeeder::class,
            CtaSectionSeeder::class,
        ]);
    }
}
