<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Permohonan extends Model {
    public const STATUS = ['diajukan','perlu_dilengkapi','dilengkapi','diverifikasi','diproses','selesai','ditolak'];
    public const STATUS_AWAL = 'diajukan';
    public const STATUS_AKHIR = ['selesai','ditolak'];
    public const LABEL = ['perlu_dilengkapi'=>'Perlu dilengkapi','dilengkapi'=>'Sudah dilengkapi'];
    public static function nama(string $s): string { return self::LABEL[$s] ?? ucfirst($s); }
    /**
     * Alur satu arah: diajukan → diverifikasi → diproses → selesai (atau ditolak).
     * Pengecualian sebelum diverifikasi: petugas dapat meminta kekurangan dokumen ("perlu_dilengkapi").
     * Pemohon lalu mengunggah berkas pelengkap (status otomatis "dilengkapi"); petugas boleh meminta lagi bila masih kurang.
     * Setelah diverifikasi, tahap yang sudah dilewati tidak bisa dipilih lagi. "selesai"/"ditolak" mengunci permohonan.
     */
    public function statusTersedia(): array {
        if ($this->sudahFinal()) return [];
        $hilir = ['diverifikasi','diproses','selesai','ditolak'];
        return match ($this->status) {
            'perlu_dilengkapi' => ['perlu_dilengkapi','ditolak'], // menunggu pemohon; belum bisa diverifikasi sebelum berkas dikirim
            'diajukan','dilengkapi' => [$this->status,'perlu_dilengkapi',...$hilir],
            default => array_slice($hilir, max(0, (int) array_search($this->status, $hilir, true))),
        };
    }
    public function sudahFinal(): bool { return in_array($this->status, self::STATUS_AKHIR, true); }
    public function menungguBerkas(): bool { return $this->status === 'perlu_dilengkapi'; }
    protected $fillable = ['kode_lacak','user_id','layanan_id','perihal','uraian','lampiran','status','tenggat'];
    protected $casts = ['uraian'=>'encrypted','tenggat'=>'date'];
    public function getRouteKeyName(): string { return 'kode_lacak'; } // cegah enumerasi ID
    public function user() { return $this->belongsTo(User::class); }
    public function layanan() { return $this->belongsTo(Layanan::class); }
    public function berkasTambahan() { return $this->hasMany(BerkasTambahan::class)->orderBy('id'); }
    public function logs() { return $this->hasMany(LogAudit::class)->orderBy('id'); }
    public function terlambat(): bool { return !in_array($this->status,['selesai','ditolak']) && now()->startOfDay()->gt($this->tenggat); }
}