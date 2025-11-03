<?php

// di app/Models/Penerimaan.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penerimaan extends Model
{
    protected $table = 'penerimaan';
    
    use HasFactory;

    /**
     * Atribut yang boleh diisi secara massal.
     */
    protected $fillable = [
        'referensi',
        'kontak',
        'tipe_operasi',
        'tanggal_terjadwal',
        'dokumen_sumber',
        'penanggung_jawab',
        'status',
        'catatan',
    ];

    public function linis()
    {
        return $this->hasMany(PenerimaanLini::class);
    }
}
