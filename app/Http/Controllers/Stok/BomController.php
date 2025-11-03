<?php

namespace App\Http\Controllers\Stok;

use App\Http\Controllers\Controller;
use App\Models\Produk; // <-- Impor model Produk
use Illuminate\Http\Request;
use App\Models\Bom;
use App\Models\BomKomponen;
use Illuminate\Support\Facades\DB;

class BomController extends Controller
{
    /**
     * Menampilkan formulir untuk membuat BOM baru untuk produk tertentu.
     */
    public function create(Produk $produk)
    {
        // Membuat referensi default
        $defaultRef = $produk->nama_produk . ' (baru) 1';

        // 4. Ambil SEMUA produk untuk dropdown komponen
        // Kita tidak ingin produk induk (Casing) menjadi komponennya sendiri
        $komponen_list = Produk::where('id', '!=', $produk->id)
                               ->orderBy('nama_produk', 'asc')
                               ->get(['id', 'nama_produk', 'kode_aset']);

        return view('stok.produk-bom-form', [
            'produk' => $produk,
            'defaultRef' => $defaultRef,
            'komponen_list' => $komponen_list // <-- 5. Kirim ke view
        ]);
    }

    /**
     * Menyimpan BOM baru. (Kita akan implementasikan ini nanti)
     */
    public function store(Request $request, Produk $produk)
    {
        // 6. Validasi data utama
        $validatedData = $request->validate([
            'kuantitas' => 'required|numeric|min:0.01',
            'referensi' => 'nullable|string',
            'jenis_bom' => 'required|string',
            // Validasi array komponen
            'komponen_id' => 'required|array',
            'komponen_id.*' => 'required|exists:produk,id',
            'komponen_kuantitas' => 'required|array',
            'komponen_kuantitas.*' => 'required|numeric|min:0.01',
        ]);

        // 7. Gunakan Transaksi Database
        // Ini memastikan jika salah satu komponen gagal disimpan,
        // data BOM utama juga tidak akan disimpan (dibatalkan).
        try {
            DB::beginTransaction();

            // 8. Simpan data BOM utama
            $bom = Bom::create([
                'produk_id' => $produk->id,
                'kuantitas' => $validatedData['kuantitas'],
                'referensi' => $validatedData['referensi'],
                'jenis_bom' => $validatedData['jenis_bom'],
            ]);

            // 9. Loop dan simpan setiap komponen
            foreach ($validatedData['komponen_id'] as $index => $komponenId) {
                BomKomponen::create([
                    'bom_id' => $bom->id,
                    'komponen_produk_id' => $komponenId,
                    'kuantitas' => $validatedData['komponen_kuantitas'][$index],
                ]);
            }

            // 10. Jika semua berhasil, simpan permanen
            DB::commit();

        } catch (\Exception $e) {
            // 11. Jika ada error, batalkan semua
            DB::rollBack();
            // Kirim pesan error kembali
            return back()->withInput()->with('error', 'Gagal menyimpan BOM: ' . $e->getMessage());
        }

        // 12. Redirect ke halaman daftar BOM
        return redirect()->route('stok.produk.bom', $produk->id)->with('success', 'BOM berhasil dibuat!');
    }

    public function edit(Produk $produk, Bom $bom)
    {
        // Muat komponen yang terkait dengan BOM ini
        $bom->load('komponens.produk'); 

        // Ambil daftar SEMUA produk untuk dropdown (sama seperti 'create')
        $komponen_list = Produk::where('id', '!=', $produk->id)
                               ->orderBy('nama_produk', 'asc')
                               ->get(['id', 'nama_produk', 'kode_aset']);

        return view('stok.produk-bom-form', [
            'produk' => $produk,
            'bom' => $bom, // <-- Kirim data BOM yang ada
            'komponen_list' => $komponen_list // <-- Kirim daftar produk
        ]);
    }

    /**
     * Memperbarui BOM yang ada di database.
     */
    public function update(Request $request, Produk $produk, Bom $bom)
    {
        // 1. Validasi (sama seperti store)
        $validatedData = $request->validate([
            'kuantitas' => 'required|numeric|min:0.01',
            'referensi' => 'nullable|string',
            'jenis_bom' => 'required|string',
            'komponen_id' => 'required|array',
            'komponen_id.*' => 'required|exists:produk,id',
            'komponen_kuantitas' => 'required|array',
            'komponen_kuantitas.*' => 'required|numeric|min:0.01',
        ]);

        try {
            DB::beginTransaction();

            // 2. Update BOM utama
            $bom->update([
                'kuantitas' => $validatedData['kuantitas'],
                'referensi' => $validatedData['referensi'],
                'jenis_bom' => $validatedData['jenis_bom'],
            ]);

            // 3. Strategi: Hapus semua komponen lama
            $bom->komponens()->delete();

            // 4. Buat ulang semua komponen dari data form
            foreach ($validatedData['komponen_id'] as $index => $komponenId) {
                BomKomponen::create([
                    'bom_id' => $bom->id,
                    'komponen_produk_id' => $komponenId,
                    'kuantitas' => $validatedData['komponen_kuantitas'][$index],
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui BOM: ' . $e->getMessage());
        }

        return redirect()->route('stok.produk.bom', $produk->id)->with('success', 'BOM berhasil diperbarui!');
    }

    /**
     * Menghapus BOM dari database.
     */
    public function destroy(Produk $produk, Bom $bom)
    {
        try {
            // Karena kita set 'onDelete('cascade')' di migrasi,
            // menghapus BOM akan otomatis menghapus semua komponennya.
            $bom->delete();
            
            return redirect()->route('stok.produk.bom', $produk->id)->with('success', 'BOM berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('stok.produk.bom', $produk->id)->with('error', 'Gagal menghapus BOM.');
        }
    }
}