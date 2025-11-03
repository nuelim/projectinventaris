<?php

namespace App\Http\Controllers\Stok;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Penerimaan; // 1. Impor Model kita
use App\Models\Produk;
use App\Models\PenerimaanLini;
use Illuminate\Support\Facades\Session; // 2. Impor Session (untuk data user)
use Illuminate\Validation\Rule;

class PenerimaanController extends Controller
{
    /**
     * Menampilkan halaman daftar/kanban (List View).
     */
    public function index()
    {
        // Ambil semua data penerimaan dari database
        $penerimaans = Penerimaan::orderBy('tanggal_terjadwal', 'desc')->get();

        // Kirim data ke view
        return view('stok.penerimaan', ['penerimaans' => $penerimaans]);
    }

    /**
     * Menampilkan formulir "Buat Baru" (Form View).
     */
    /**
     * Menampilkan formulir "Buat Baru" (Form View).
     */
    public function create()
    {
        $namaUser = Session::get('user_email', 'Super Admin');
        $namaUser = ucfirst(explode('@', $namaUser)[0]);

        // Ambil semua produk untuk dropdown
        $produk_list = Produk::orderBy('nama_produk', 'asc')->get(['id', 'nama_produk', 'kode_aset']);

        return view('stok.penerimaan-form', [
            'penanggungJawab' => $namaUser,
            'produk_list' => $produk_list // <-- KIRIM DAFTAR PRODUK
        ]);
    }

    /**
     * Menyimpan data baru dari formulir ke database.
     */
    public function store(Request $request)
    {
        // 1. Cek apakah tombol "Validasi" yang diklik (dari Kode 1)
        $is_validating = $request->has('validate');

        // 2. Mulai Transaksi Database (dari Kode 2)
        // Ini akan mencakup simpan Penerimaan, PenerimaanLini, dan update stok
        DB::beginTransaction();

        try {
            // 3. Validasi input
            // Kita gunakan validasi dari Kode 2, tapi sedikit disesuaikan
            $validatedData = $request->validate([
                'referensi' => 'required|string|unique:penerimaan',
                'kontak' => 'required|string',
                'tipe_operasi' => 'required|string',
                'tanggal_terjadwal' => 'required|date',
                'dokumen_sumber' => 'nullable|string',
                'penanggung_jawab' => 'required|string',
                'catatan' => 'nullable|string',

                // Validasi array (mengambil yang terbaik dari kedua kode)
                'produk_id' => 'nullable|array', 
                
                // 'required_with' (dari Kode 1) lebih baik
                // 'exists:produks,id' (dari Kode 2) - sesuaikan nama tabel Anda
                'produk_id.*' => 'required_with:produk_id|integer|exists:produks,id', 
                
                'kuantitas_demand' => 'nullable|array',
                'kuantitas_demand.*' => 'required|numeric|min:0',

                // Pastikan validasi untuk kuantitas_selesai ada
                'kuantitas_selesai' => 'nullable|array',
                'kuantitas_selesai.*' => 'nullable|numeric|min:0', 
            ]);

            // 4. Buat data Penerimaan baru (dari Kode 2)
            $penerimaan = new Penerimaan();
            $penerimaan->referensi = $validatedData['referensi'];
            $penerimaan->kontak = $validatedData['kontak'];
            $penerimaan->tipe_operasi = $validatedData['tipe_operasi'];
            $penerimaan->tanggal_terjadwal = $validatedData['tanggal_terjadwal'];
            $penerimaan->dokumen_sumber = $validatedData['dokumen_sumber'];
            $penerimaan->penanggung_jawab = $validatedData['penanggung_jawab'];
            $penerimaan->catatan = $validatedData['catatan'];
            
            // --- LOGIKA DARI KODE 1 ---
            // Tentukan status berdasarkan tombol yang diklik
            $penerimaan->status = $is_validating ? 'Selesai' : 'Draft';
            // --- SELESAI LOGIKA KODE 1 ---
            
            $penerimaan->save(); // Simpan untuk mendapatkan ID

            // 5. Simpan baris-baris produk (PenerimaanLini)
            if (!empty($validatedData['produk_id'])) {
                foreach ($validatedData['produk_id'] as $index => $produkId) {
                    
                    // Ambil kuantitas dari data yang sudah divalidasi
                    $kuantitas_demand = $validatedData['kuantitas_demand'][$index] ?? 0;
                    $kuantitas_selesai = $validatedData['kuantitas_selesai'][$index] ?? 0;

                    PenerimaanLini::create([
                        'penerimaan_id' => $penerimaan->id,
                        'produk_id' => $produkId,
                        'kuantitas_demand' => $kuantitas_demand,
                        'kuantitas_selesai' => $kuantitas_selesai, // Simpan juga kuantitas selesai
                    ]);

                    // --- LOGIKA DARI KODE 1 ---
                    // Jika divalidasi, update stok SEKARANG
                    // Kita gunakan 'kuantitas_selesai' karena itu jumlah yang benar-benar diterima
                    if ($is_validating && $kuantitas_selesai > 0) {
                        Produk::where('id', $produkId)->increment('kuantitas', $kuantitas_selesai);
                    }
                    // --- SELESAI LOGIKA KODE 1 ---
                }
            }
            
            // 6. Jika semua proses di atas berhasil, simpan permanen ke database
            DB::commit();

            // --- LOGIKA DARI KODE 1 ---
            // Buat pesan sukses dinamis
            $message = $is_validating ? 'Penerimaan berhasil divalidasi dan stok diperbarui!' : 'Penerimaan berhasil disimpan sebagai draf!';
            return redirect()->route('stok.penerimaan')->with('success', $message);
            // --- SELESAI LOGIKA KODE 1 ---

        } catch (\Exception $e) {
            // 7. Jika terjadi error di mana pun, batalkan semua (termasuk update stok)
            DB::rollBack();
            
            // Kembalikan ke halaman sebelumnya dengan data input
            return back()->withInput()->with('error', 'Gagal menyimpan Penerimaan: ' . $e->getMessage());
        }
    }

    public function edit(Penerimaan $penerimaan)
{
    // Muat data lini produk yang terkait
    $penerimaan->load('linis.produk');

    // Ambil semua produk untuk dropdown
    $produk_list = Produk::orderBy('nama_produk', 'asc')->get(['id', 'nama_produk', 'kode_aset']);

    return view('stok.penerimaan-form', [
        'penerimaan' => $penerimaan, // Kirim data yang ada
        'produk_list' => $produk_list // Kirim daftar produk
    ]);
}

    /**
     * Memperbarui data di database.
     */
    public function update(Request $request, Penerimaan $penerimaan)
    {
        // 1. Diambil dari Kode 1: Cek apakah dokumen sudah 'Selesai'
        if ($penerimaan->status == 'Selesai') {
            return back()->with('error', 'Dokumen yang sudah selesai tidak dapat diubah.');
        }

        // 2. Gabungan Validasi dari Kode 1 dan Kode 2
        $validatedData = $request->validate([
            // Validasi field utama (diambil dari Kode 2)
            'referensi' => [
                'required',
                'string',
                Rule::unique('penerimaan')->ignore($penerimaan->id),
            ],
            'kontak' => 'required|string',
            'tipe_operasi' => 'required|string',
            'tanggal_terjadwal' => 'required|date',
            'dokumen_sumber' => 'nullable|string',
            'penanggung_jawab' => 'required|string',
            'catatan' => 'nullable|string',

            // Validasi field lini (diambil dari Kode 1)
            'produk_id' => 'nullable|array',
            'produk_id.*' => 'required_with:produk_id|exists:produk,id',
            'kuantitas_demand' => 'nullable|array',
            'kuantitas_demand.*' => 'nullable|numeric|min:0',
        ]);

        // 3. Diambil dari Kode 1: Cek tombol mana yang ditekan
        $is_validating = $request->has('validate');

        try {
            DB::beginTransaction();

            // 4. Update data utama (logika dari Kode 1)
            $penerimaan->fill($validatedData);
            $penerimaan->status = $is_validating ? 'Selesai' : 'Draft';
            $penerimaan->save();

            // 5. Hapus lini lama (logika umum)
            $penerimaan->linis()->delete();

            // 6. Buat ulang lini baru (logika dari Kode 1, termasuk update stok)
            if ($request->has('produk_id')) {
                foreach ($validatedData['produk_id'] as $index => $produkId) {
                    // Gunakan '?? 0' untuk keamanan jika kuantitas tidak ada
                    $kuantitas = $validatedData['kuantitas_demand'][$index] ?? 0;

                    PenerimaanLini::create([
                        'penerimaan_id' => $penerimaan->id,
                        'produk_id' => $produkId,
                        'kuantitas_demand' => $kuantitas,
                    ]);

                    // Jika divalidasi (Tombol 'Validate' ditekan), update stok SEKARANG
                    if ($is_validating && $kuantitas > 0) {
                        Produk::where('id', $produkId)->increment('kuantitas', $kuantitas);
                    }
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            // Menggunakan pesan error yang lebih detail dari Kode 1
            return back()->withInput()->with('error', 'Gagal memperbarui: ' . $e->getMessage());
        }

        // 7. Redirect dengan pesan dinamis (diambil dari Kode 1)
        $message = $is_validating ? 'Penerimaan berhasil divalidasi dan stok diperbarui!' : 'Perubahan draf berhasil disimpan!';
        return redirect()->route('stok.penerimaan')->with('success', $message);
    }

    /**
     * Menghapus data dari database.
     */
    public function destroy(Penerimaan $penerimaan)
    {
        try {
            // Hapus data
            $penerimaan->delete();
            // Redirect dengan pesan sukses
            return redirect()->route('stok.penerimaan')->with('success', 'Penerimaan berhasil dihapus.');
        } catch (\Exception $e) {
            // Tangkap jika ada error (misal: foreign key constraint)
            return redirect()->route('stok.penerimaan')->with('error', 'Gagal menghapus data.');
        }
    }
}
