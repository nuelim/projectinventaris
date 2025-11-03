<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenerimaanLini extends Model
{
    use HasFactory;

    protected $table = 'penerimaan_linis';
    protected $fillable = ['penerimaan_id', 'produk_id', 'kuantitas_demand'];

    // Relasi ke Produk
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
