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
    Schema::create('penerimaan_linis', function (Blueprint $table) {
        $table->id();
        // ID dari tabel 'penerimaan' (bukan 'penerimaans')
        $table->foreignId('penerimaan_id')->constrained('penerimaan')->onDelete('cascade');
        // ID dari tabel 'produk'
        $table->foreignId('produk_id')->constrained('produk')->onDelete('cascade');
        $table->decimal('kuantitas_demand', 15, 2); // Kuantitas "Demand"
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penerimaan_linis');
    }
};
