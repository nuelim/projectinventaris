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
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->string('nama_produk');
            $table->string('gambar')->nullable();
            $table->string('tipe_produk')->default('Barang'); // Barang, Layanan, Combo
            $table->boolean('lacak_inventaris')->default(true);
            $table->decimal('harga', 15, 2)->nullable();
            $table->string('kategori')->nullable();
            $table->string('kode_aset')->unique()->nullable();
            $table->string('lokasi')->nullable();
            $table->string('bagian')->nullable();
            $table->string('kode_po')->nullable();
            $table->string('kode_pr')->nullable();
            $table->string('pengguna')->nullable();
            $table->date('tanggal_masuk')->nullable();
            $table->string('umur_aset')->nullable();
            $table->text('catatan_internal')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
