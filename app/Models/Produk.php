<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
        
    use HasFactory;

    protected $table = 'produk'; // <-- TAMBAHKAN BARIS INI

    protected $fillable = [
        'nama_produk', 'gambar', 'tipe_produk', 'lacak_inventaris', 'harga',
        'kategori', 'kode_aset', 'lokasi', 'bagian', 'kode_po', 'kode_pr',
        'pengguna', 'tanggal_masuk', 'umur_aset', 'catatan_internal', 'kuantitas'
    ];

    /**
     * Mendefinisikan relasi: Satu Produk memiliki banyak BOM.
     */
    public function boms()
    {
        return $this->hasMany(Bom::class);
    }
}
