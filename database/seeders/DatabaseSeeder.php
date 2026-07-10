<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\HasilPanen; // import model hasil panen

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Contoh user dummy
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Data dummy hasil panen
        HasilPanen::create([
            'nama_komoditas' => 'Padi',
            'jumlah_kg' => 1200,
            'tanggal_panen' => '2026-06-01',
        ]);

        HasilPanen::create([
            'nama_komoditas' => 'Jagung',
            'jumlah_kg' => 800,
            'tanggal_panen' => '2026-06-02',
        ]);

        HasilPanen::create([
            'nama_komoditas' => 'Kedelai',
            'jumlah_kg' => 500,
            'tanggal_panen' => '2026-06-03',
        ]);

        HasilPanen::create([
            'nama_komoditas' => 'Singkong',
            'jumlah_kg' => 1000,
            'tanggal_panen' => '2026-06-04',
        ]);

        HasilPanen::create([
            'nama_komoditas' => 'Ubi Jalar',
            'jumlah_kg' => 700,
            'tanggal_panen' => '2026-06-05',
        ]);
    }
}
