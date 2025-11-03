<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penerimaan', function (Blueprint $table) {
            $table->id();
            $table->string('referensi')->unique(); // WH/IN/00001
            $table->string('kontak'); // Lumber Inc
            $table->string('tipe_operasi'); // nuel: Penerimaan
            $table->dateTime('tanggal_terjadwal');
            $table->string('dokumen_sumber')->nullable(); // PO0032
            $table->string('penanggung_jawab')->nullable(); // Nuel
            $table->string('status')->default('Draft'); // Draft, Siap, Selesai
            $table->timestamps(); // created_at dan updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penerimaan');
    }
};