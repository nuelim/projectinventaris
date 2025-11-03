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
        $table->decimal('kuantitas_selesai', 15, 2)
              ->default(0)
              ->after('kuantitas_demand'); // Setelah kolom demand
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
