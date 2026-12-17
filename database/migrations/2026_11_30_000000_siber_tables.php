<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role', 20)->default('warga')->after('email');
            $t->text('nik')->nullable();                       // terenkripsi (AES-256)
            $t->string('nik_hash', 64)->nullable()->unique();  // HMAC: validasi unik tanpa membuka NIK
        });
        Schema::create('layanans', function (Blueprint $t) {
            $t->id(); $t->string('nama'); $t->unsignedSmallInteger('sla_hari'); $t->text('deskripsi')->nullable(); $t->timestamps();
        });
        Schema::create('permohonans', function (Blueprint $t) {
            $t->id(); $t->string('kode_lacak', 12)->unique();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('layanan_id')->constrained()->restrictOnDelete();
            $t->string('perihal', 150); $t->text('uraian'); $t->string('lampiran')->nullable();
            $t->string('status', 20)->default('diajukan')->index();
            $t->date('tenggat'); $t->timestamps();
        });
        Schema::create('log_audits', function (Blueprint $t) {
            $t->id(); $t->foreignId('permohonan_id')->nullable()->constrained()->nullOnDelete();
            $t->unsignedBigInteger('user_id')->nullable();
            $t->string('aksi', 50); $t->string('keterangan', 500);
            $t->char('prev_hash', 64); $t->char('hash', 64); $t->timestamp('created_at');
        });
        Schema::create('pengaduans', function (Blueprint $t) {  // anonim: tanpa user_id & tanpa IP
            $t->id(); $t->string('kode_lacak', 12)->unique();
            $t->string('kategori', 40); $t->string('instansi', 120); $t->text('uraian');
            $t->string('status', 20)->default('diterima'); $t->text('tanggapan')->nullable(); $t->timestamps();
        });
    }
    public function down(): void {
        foreach (['pengaduans','log_audits','permohonans','layanans'] as $x) Schema::dropIfExists($x);
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role','nik','nik_hash']));
    }
};
