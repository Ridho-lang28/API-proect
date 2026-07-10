<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HasilPanen;

class HasilPanenSeeder extends Seeder
{
    public function run()
    {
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
    }
}
