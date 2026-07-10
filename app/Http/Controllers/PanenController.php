<?php

namespace App\Http\Controllers;

use App\Models\HasilPanen;
use App\Http\Requests\StoreHasilPanenRequest;
use App\Http\Resources\HasilPanenResource;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PanenController extends Controller
{
    /**
     * GET ALL + Filtering & Pagination
     */
    public function index(Request $request)
    {
        $query = HasilPanen::query();

        // Fitur Filtering berdasarkan nama komoditas
        if ($request->has('nama_komoditas')) {
            $query->where('nama_komoditas', 'like', '%' . $request->nama_komoditas . '%');
        }

        // Pagination default 10 data per halaman
        $panens = $query->paginate(10);

        return HasilPanenResource::collection($panens);
    }

    /**
     * POST (Create) + Form Request Validation
     */
    public function store(StoreHasilPanenRequest $request)
    {
        $panen = HasilPanen::create($request->validated());

        return (new HasilPanenResource($panen))
            ->additional(['message' => 'Data panen berhasil dicatat'])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * GET BY ID + Error Handling Manual
     */
    public function show($id)
    {
        try {
            $panen = HasilPanen::findOrFail($id);
            return new HasilPanenResource($panen);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => 'Resource tidak ditemukan',
                'message' => 'Data panen dengan ID ' . $id . ' tidak ada di sistem.'
            ], 404);
        }
    }

    /**
     * UPDATE (PUT/PATCH) - TUGAS MANDIRI
     */
    public function update(StoreHasilPanenRequest $request, $id)
    {
        try {
            $panen = HasilPanen::findOrFail($id);
            
            // Update data dengan data yang sudah tervalidasi
            $panen->update($request->validated());
            
            return (new HasilPanenResource($panen))
                ->additional(['message' => 'Data panen berhasil diperbarui'])
                ->response()
                ->setStatusCode(200);
                
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => 'Resource tidak ditemukan',
                'message' => 'Data panen dengan ID ' . $id . ' tidak ada di sistem.'
            ], 404);
        }
    }

    /**
     * DELETE - TUGAS MANDIRI
     */
    public function destroy($id)
    {
        try {
            $panen = HasilPanen::findOrFail($id);
            
            $panen->delete();
            
            return response()->json([
                'message' => 'Data panen berhasil dihapus',
                'data' => null
            ], 200);
            
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => 'Resource tidak ditemukan',
                'message' => 'Data panen dengan ID ' . $id . ' tidak ada di sistem.'
            ], 404);
        }
    }
}