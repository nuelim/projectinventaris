<?php

namespace App\Http\Controllers\Stok;

use App\Http\Controllers\Controller;
use App\Models\PilihanInventaris;
use Illuminate\Http\Request;

class PilihanInventarisController extends Controller
{
    /**
     * Menyimpan pilihan baru (Kategori, Lokasi, dll.) dari modal.
     */
    public function store(Request $request)
    {
        // 1. Validasi
        $validatedData = $request->validate([
            'tipe' => 'required|string',
            'nilai' => 'required|string',
            'kode' => 'nullable|string',
        ]);

        // 2. Simpan ke database
        $pilihanBaru = PilihanInventaris::create($validatedData);

        // 3. Kembalikan respons JSON
        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan!',
            'option' => $pilihanBaru // Kirim data baru kembali ke frontend
        ]);
    }
}