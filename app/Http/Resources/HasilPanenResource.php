<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HasilPanenResource extends JsonResource
{
    /**
     * Transformasi data model ke array JSON.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'nama_komoditas' => $this->nama_komoditas,
            'jumlah_panen'   => $this->jumlah_panen,
            'tanggal_panen'  => $this->tanggal_panen,
            'lokasi'         => $this->lokasi,
            'created_at'     => $this->created_at,
            'updated_at'     => $this->updated_at,
        ];
    }
}