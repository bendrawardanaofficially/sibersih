<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * permohonan_id ikut dihitung dalam hash audit. Dengan nullOnDelete, menghapus permohonan
 * membuat database mengubah log secara diam-diam dan memutus rantai. Kunci relasinya:
 * permohonan yang sudah punya jejak audit tidak boleh dihapus.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('log_audits', function (Blueprint $table) {
            $table->dropForeign(['permohonan_id']);
            $table->foreign('permohonan_id')->references('id')->on('permohonans')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('log_audits', function (Blueprint $table) {
            $table->dropForeign(['permohonan_id']);
            $table->foreign('permohonan_id')->references('id')->on('permohonans')->nullOnDelete();
        });
    }
};
