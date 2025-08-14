<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MagazineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $magazines = [
            ['volume' => 18, 'title' => 'E-Magazine The Nautical Vol 18'],
            ['volume' => 17, 'title' => 'E-Magazine The Nautical Vol 17'],
            ['volume' => 16, 'title' => 'E-Magazine The Nautical Vol 16'],
            ['volume' => 15, 'title' => 'E-Magazine The Nautical Vol 15'],
            ['volume' => 14, 'title' => 'E-Magazine The Nautical Vol 14'],
            ['volume' => 13, 'title' => 'E-Magazine The Nautical Vol 13'],
        ];

        foreach ($magazines as $magazine) {
            DB::table('magazines')->insert([
                'title' => $magazine['title'],
                'volume' => $magazine['volume'],
                'slug' => Str::slug($magazine['title']),
                'cover_image_url' => 'https://placehold.co/400x550/0d1a2e/ffffff?text=Cover+Vol+'.$magazine['volume'],
                'external_link' => '#', // Ganti dengan link asli
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}