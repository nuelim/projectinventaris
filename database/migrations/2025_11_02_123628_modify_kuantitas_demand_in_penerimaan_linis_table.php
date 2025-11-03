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
    Schema::table('penerimaan_linis', function (Blueprint $table) {
        // Mengubah kolom agar bisa null dan defaultnya 0
        $table->decimal('kuantitas_demand', 15, 2)->default(0)->change();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penerimaan_linis', function (Blueprint $table) {
            //
        });
    }
};
