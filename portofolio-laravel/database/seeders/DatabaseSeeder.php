<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
        ]);

        // Seed 3 project asli dari portfolio lama
        Project::insert([
            ['title' => 'IoT Pendeteksi Banjir', 'description' => 'Sistem monitoring banjir berbasis IoT menggunakan sensor ultrasonik dan notifikasi real-time.', 'image_url' => 'img/project/iot pendeteksi banjir.png', 'link' => '#', 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Temu Kopling', 'description' => 'Aplikasi platform pertemuan dan komunitas berbasis web dengan fitur manajemen anggota.', 'image_url' => 'img/project/temu kopling.png', 'link' => '#', 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Website Umroh', 'description' => 'Website informasi dan pendaftaran paket umroh dengan desain modern dan responsif.', 'image_url' => 'img/project/website umroh.png', 'link' => '#', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
