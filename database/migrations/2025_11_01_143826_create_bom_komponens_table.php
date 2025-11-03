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
    Schema::create('bom_komponens', function (Blueprint $table) {
        $table->id();
        // ID BOM induk
        $table->foreignId('bom_id')->constrained('boms')->onDelete('cascade');
        // ID produk komponen (misal: Baut, Sekrup)
        $table->foreignId('komponen_produk_id')->constrained('produk')->onDelete('cascade');
        $table->decimal('kuantitas', 15, 2);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bom_komponens');
    }
};
