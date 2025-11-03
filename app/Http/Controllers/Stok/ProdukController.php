<?php

namespace App\Http\Controllers\Stok;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage; // <-- TAMBAHKAN INI
use App\Models\PilihanInventaris;
use App\Models\Bom; // <-- TAMBAHKAN INI

class ProdukController extends Controller
{
    // Opsi dropdown (data dummy)
    private function getDropdownOptions()
    {
        // Ambil data dari tabel baru
        $kategori = PilihanInventaris::where('tipe', 'kategori')->select('kode', 'nilai')->get();
        $lokasi = PilihanInventaris::where('tipe', 'lokasi')->select('kode', 'nilai')->get();
        $bagian = PilihanInventaris::where('tipe', 'bagian')->select('kode', 'nilai')->get();
        $pengguna = PilihanInventaris::where('tipe', 'pengguna')->select('kode', 'nilai')->get();
        
        return [
            'kategori' => $kategori,
            'lokasi' => $lokasi,
            'bagian' => $bagian,
            'pengguna' => $pengguna
        ];
    }

    /**
     * Menampilkan halaman daftar produk.
     */
    public function index()
    {
        $produks = Produk::orderBy('nama_produk', 'asc')->get();
        return view('stok.produk', ['produk' => $produks]);
    }

    /**
     * Menampilkan formulir "Buat Baru".
     */
    public function create()
    {
        return view('stok.produk-form', [
            'options' => $this->getDropdownOptions()
        ]);
    }

    /**
     * Menyimpan produk baru.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'tipe_produk' => 'required|string',
            'kuantitas' => 'nullable|numeric|min:0',
            'lacak_inventaris' => 'nullable',
            'harga' => 'nullable|numeric',
            'kategori' => 'nullable|string',
            'kode_aset' => 'nullable|string|unique:produk',
            'lokasi' => 'nullable|string',
            'bagian' => 'nullable|string',
            'kode_po' => 'nullable|string',
            'kode_pr' => 'nullable|string',
            'pengguna' => 'nullable|string',
            'tanggal_masuk' => 'nullable|date',
            'umur_aset' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'catatan_internal' => 'nullable|string',
        ]);

        // Handle checkbox
        $validatedData['lacak_inventaris'] = $request->has('lacak_inventaris');

        if ($request->hasFile('gambar')) {
            // Simpan file di 'storage/app/public/produk_images'
            // dan simpan path-nya (mis: 'produk_images/namafile.jpg') ke database
            $path = $request->file('gambar')->store('produk_images', 'public');
            $validatedData['gambar'] = $path;
        }

        Produk::create($validatedData);

        return redirect()->route('stok.produk.index')->with('success', 'Produk berhasil dibuat!');
    }

    /**
     * Menampilkan formulir "Edit".
     */
    public function edit(Produk $produk)
    {
        return view('stok.produk-form', [
            'produk' => $produk,
            'options' => $this->getDropdownOptions()
        ]);
    }

    /**
     * Memperbarui produk yang ada.
     */
    public function update(Request $request, Produk $produk)
    {
        $validatedData = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'tipe_produk' => 'required|string',
            'kuantitas' => 'nullable|numeric|min:0',
            'lacak_inventaris' => 'nullable',
            'harga' => 'nullable|numeric',
            'kategori' => 'nullable|string',
            'kode_aset' => ['nullable', 'string', Rule::unique('produk')->ignore($produk->id)],
            'lokasi' => 'nullable|string',
            'bagian' => 'nullable|string',
            'kode_po' => 'nullable|string',
            'kode_pr' => 'nullable|string',
            'pengguna' => 'nullable|string',
            'tanggal_masuk' => 'nullable|date',
            'umur_aset' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'catatan_internal' => 'nullable|string',
        ]);

        // Handle checkbox
        $validatedData['lacak_inventaris'] = $request->has('lacak_inventaris');

        if ($request->hasFile('gambar')) {
            // 1. Hapus gambar lama jika ada
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }

            // 2. Simpan gambar baru
            $path = $request->file('gambar')->store('produk_images', 'public');
            $validatedData['gambar'] = $path;
        }

        $produk->update($validatedData);

        return redirect()->route('stok.produk.index')->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Menghapus produk.
     */
    public function destroy(Produk $produk)
    {
        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();
        return redirect()->route('stok.produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Menampilkan halaman Daftar Kebutuhan Material (BOM) untuk produk spesifik.
     */
    public function showBoms(Produk $produk)
    {
        // Ambil semua BOM yang terkait dengan produk ini
        // Kita juga memuat 'produk' agar bisa diakses di loop
        $boms = $produk->boms()->with('produk')->latest()->get();

        return view('stok.produk-bom', [
            'produk' => $produk,
            'boms' => $boms // <-- KIRIM DATA BOM KE VIEW
        ]);
    }
}
