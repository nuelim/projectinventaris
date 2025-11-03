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
    Schema::table('produk', function (Blueprint $table) {
        $table->decimal('kuantitas', 15, 2)  // Total 15 digit, 2 di belakang koma
              ->default(0)
              ->after('lacak_inventaris'); // Posisi logis setelah 'lacak_inventaris'
    });
}

public function down(): void
{
    Schema::table('produk', function (Blueprint $table) {
        $table->dropColumn('kuantitas');
    });
}
};
