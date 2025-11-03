<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PilihanInventaris extends Model
{
    use HasFactory;
    
    // Gunakan nama tabel singular
    protected $table = 'pilihan_inventaris'; 

    protected $fillable = [
        'tipe',
        'nilai',
        'kode',
    ];
}