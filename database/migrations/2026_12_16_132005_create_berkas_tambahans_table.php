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
    Schema::create('berkas_tambahans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('permohonan_id')->constrained('permohonans')->cascadeOnDelete();
        $table->string('path');
        $table->string('nama', 150);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berkas_tambahans');
    }
};
