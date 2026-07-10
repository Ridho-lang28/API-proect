<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilPanen extends Model
{
    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'nama_komoditas',
        'jumlah_panen',
        'tanggal_panen',
        'lokasi',
        // Tambahkan kolom lain jika ada di tabel hasil_panen milikmu
    ];
}