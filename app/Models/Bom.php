<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bom extends Model
{
    use HasFactory;

    // app/Models/Bom.php
    protected $table = 'boms';
    protected $fillable = ['produk_id', 'kuantitas', 'referensi', 'jenis_bom'];

    /**
     * Mendefinisikan relasi: Satu BOM dimiliki oleh satu Produk.
     */
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    /**
     * Relasi: Satu BOM memiliki banyak baris komponen.
     */
    public function komponens()
    {
        return $this->hasMany(BomKomponen::class);
    }
}
