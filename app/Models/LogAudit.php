<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/** Jejak audit berantai-hash (tamper-evident): mengubah/menghapus satu baris memutus rantai. */
class LogAudit extends Model {
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = ['created_at'=>'datetime'];
    private const NOL = '0000000000000000000000000000000000000000000000000000000000000000';

    /** Label ramah publik untuk setiap jenis aksi (tanpa data pribadi). */
    public const LABEL = [
        'akun.daftar' => 'Akun warga terdaftar',
        'akun.masuk' => 'Masuk ke sistem',
        'permohonan.dibuat' => 'Permohonan diajukan',
        'permohonan.status' => 'Status permohonan diperbarui',
        'permohonan.dilengkapi' => 'Berkas pelengkap diunggah',
        'lampiran.diakses' => 'Lampiran dibuka',
        'pengaduan.ditanggapi' => 'Pengaduan ditindaklanjuti',
    ];

    public function labelAksi(): string
    {
        return self::LABEL[$this->aksi] ?? ucfirst(str_replace(['.', '_'], ' ', $this->aksi));
    }

    private static function hitung($prev,$pid,$uid,$aksi,$ket,$waktu): string {
        return hash('sha256', implode('|', [$prev,$pid,$uid,$aksi,$ket,$waktu]));
    }
    public static function catat(string $aksi, string $ket, ?int $pid = null): void {
        DB::transaction(function () use ($aksi,$ket,$pid) {
            $prev = static::lockForUpdate()->latest('id')->value('hash') ?? self::NOL;
            $now = now()->format('Y-m-d H:i:s'); $uid = auth()->id();
            static::create(['permohonan_id'=>$pid,'user_id'=>$uid,'aksi'=>$aksi,'keterangan'=>$ket,
                'prev_hash'=>$prev,'hash'=>self::hitung($prev,$pid,$uid,$aksi,$ket,$now),'created_at'=>$now]);
        });
        Cache::forget('stat.integritas');
    }

    public static function rantaiValid(): bool {
        return self::periksaRantai()['valid'];
    }

    /**
     * Hitung ulang seluruh rantai hash dari blok pertama.
     *
     * @return array{valid: bool, total: int, putus_di: int|null, hash_terakhir: string|null, diperiksa: string}
     */
    public static function periksaRantai(): array {
        $prev = self::NOL; $total = 0; $putusDi = null;
        foreach (static::orderBy('id')->cursor() as $l) {
            $total++;
            if ($putusDi !== null) {
                continue;
            }
            $h = self::hitung($prev,$l->permohonan_id,$l->user_id,$l->aksi,$l->keterangan,$l->created_at->format('Y-m-d H:i:s'));
            if ($l->prev_hash !== $prev || $l->hash !== $h) {
                $putusDi = $l->id;
            }
            $prev = $l->hash;
        }

        return ['valid'=>$putusDi === null, 'total'=>$total, 'putus_di'=>$putusDi,
            'hash_terakhir'=>$total > 0 ? $prev : null, 'diperiksa'=>now()->toIso8601String()];
    }
}