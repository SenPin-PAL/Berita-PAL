<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('announcements')->insert([
            [
                'title' => 'Tips & Trik Lindungi Diri Dari Phising',
                'slug' => Str::slug('Tips & Trik Lindungi Diri Dari Phising'),
                'image_url' => 'https://placehold.co/400x600/1E40AF/FFFFFF?text=Poster+Phising',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Lindungi Data Anda dari Penjahat Digital',
                'slug' => Str::slug('Lindungi Data Anda dari Penjahat Digital'),
                'image_url' => 'https://placehold.co/400x600/06B6D4/FFFFFF?text=Poster+Data+Digital',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Donor Darah Juli 2025',
                'slug' => Str::slug('Donor Darah Juli 2025'),
                'image_url' => 'https://placehold.co/400x600/FFFFFF/dc2626?text=Poster+Donor+Darah',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Bersih Hanggar Kapal Selam',
                'slug' => Str::slug('Bersih Hanggar Kapal Selam'),
                'image_url' => 'https://placehold.co/400x600/F97316/FFFFFF?text=Poster+Kerja+Bakti',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
