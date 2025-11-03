<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BomKomponen extends Model
{
    use HasFactory;

    protected $table = 'bom_komponens';
    protected $fillable = ['bom_id', 'komponen_produk_id', 'kuantitas'];

    /**
     * Relasi: Satu baris komponen merujuk ke satu Produk.
     */
    public function produk()
    {
        // Tentukan foreign key 'komponen_produk_id'
        return $this->belongsTo(Produk::class, 'komponen_produk_id'); 
    }
}
