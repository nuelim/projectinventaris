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
    Schema::create('boms', function (Blueprint $table) {
        $table->id();
        // ID produk induk (misal: Casing)
        $table->foreignId('produk_id')->constrained('produk')->onDelete('cascade');
        $table->decimal('kuantitas', 15, 2)->default(1.00);
        $table->string('referensi')->nullable();
        $table->string('jenis_bom')->default('Produksi produk ini'); // Opsi: "Produksi produk ini" atau "Set"
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('boms');
    }
};
