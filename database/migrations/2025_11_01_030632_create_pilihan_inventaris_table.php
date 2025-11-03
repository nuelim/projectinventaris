<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pilihan_inventaris', function (Blueprint $table) {
            $table->id();
            $table->string('tipe'); // 'kategori', 'lokasi', 'bagian', 'pengguna'
            $table->string('nilai'); // 'Lampu', 'Gudang Utama'
            $table->string('kode')->nullable(); // 'LMP001', 'GDU-01'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pilihan_inventaris');
    }
};
