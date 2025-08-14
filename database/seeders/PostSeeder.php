<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus data lama untuk menghindari duplikat saat seeding ulang
        DB::table('posts')->delete();

        // Tambahkan beberapa data post contoh
        DB::table('posts')->insert([
            [
                'title' => 'Judul Berita Pertama yang Menarik',
                'slug' => Str::slug('Judul Berita Pertama yang Menarik'),
                'image_url' => 'https://placehold.co/800x400/000000/FFFFFF?text=Gambar+Berita+1',
                'content' => 'Ini adalah paragraf pertama dari konten berita pertama. Laravel adalah framework yang luar biasa untuk membangun aplikasi web dengan cepat dan elegan. Tanpa menggunakan library eksternal, kita bisa fokus pada logika inti dan styling dasar menggunakan CSS murni.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Teknologi Terbaru di Tahun 2025',
                'slug' => Str::slug('Teknologi Terbaru di Tahun 2025'),
                'image_url' => 'https://placehold.co/800x400/E8117F/FFFFFF?text=Gambar+Berita+2',
                'content' => 'Pembahasan mendalam tentang tren teknologi yang akan mendominasi tahun 2025. Mulai dari kecerdasan buatan hingga komputasi kuantum, masa depan terlihat sangat menjanjikan. Artikel ini akan mengupas tuntas apa saja yang perlu kita antisipasi.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Panduan Memasak Nasi Goreng Spesial',
                'slug' => Str::slug('Panduan Memasak Nasi Goreng Spesial'),
                'image_url' => 'https://placehold.co/800x400/3B82F6/FFFFFF?text=Gambar+Berita+3',
                'content' => 'Siapa yang tidak suka nasi goreng? Artikel ini bukan hanya sekedar resep, tetapi sebuah panduan lengkap untuk membuat nasi goreng yang lezatnya setara dengan restoran bintang lima. Lengkap dengan tips dan trik dari koki profesional.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
