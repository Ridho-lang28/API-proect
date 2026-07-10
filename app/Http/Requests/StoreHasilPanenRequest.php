<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreHasilPanenRequest extends FormRequest
{
    /**
     * Tentukan apakah user berhak melakukan request ini.
     */
    public function authorize(): bool
    {
        // WAJIB diubah jadi true agar validasi berjalan
        return true;
    }

    /**
     * Aturan validasi data.
     * Ganti nama field sesuai tabel 'hasil_panen' milikmu
     */
    public function rules(): array
    {
        return [
            'nama_komoditas' => 'required|string|max:255',
            'jumlah_panen'   => 'required|numeric|min:0',
            'tanggal_panen'  => 'required|date',
            'lokasi'         => 'nullable|string|max:255', 
            // Tambahkan field lain jika ada di tabelmu
        ];
    }
}