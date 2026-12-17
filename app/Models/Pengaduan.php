<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Pengaduan extends Model {
    public const KATEGORI = ['Pungutan liar','Suap / gratifikasi','Penyalahgunaan wewenang','Pelayanan lambat disengaja','Lainnya'];
    public const STATUS = ['diterima','ditelaah','ditindaklanjuti','selesai'];
    public const STATUS_AWAL = 'diterima';
    public const STATUS_AKHIR = ['selesai'];
    /**
     * Alur satu arah: status hanya boleh tetap (memperbarui tanggapan) atau maju ke tahap berikutnya.
     * Tahap yang sudah dilewati tidak bisa dipilih lagi, dan setelah "selesai" pengaduan terkunci.
     */
    public function statusTersedia(): array {
        if ($this->sudahFinal()) return [];
        $i = array_search($this->status, self::STATUS, true);
        return $i === false ? self::STATUS : array_slice(self::STATUS, $i);
    }
    public function sudahFinal(): bool { return in_array($this->status, self::STATUS_AKHIR, true); }
    protected $fillable = ['kode_lacak','kategori','instansi','uraian','status','tanggapan'];
    protected $casts = ['uraian'=>'encrypted'];

    /**
     * Rekap agregat untuk publik: hanya angka per kategori & status, tanpa isi laporan maupun instansi.
     *
     * @return array{total: int, status: array<string, int>, kategori: array<string, int>, ditindaklanjuti: int|null, selesai: int|null}
     */
    public static function rekapPublik(): array {
        $perStatus = static::selectRaw('status, count(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status');
        $perKategori = static::selectRaw('kategori, count(*) as jumlah')->groupBy('kategori')->pluck('jumlah', 'kategori');
        $total = (int) $perStatus->sum();
        $status = collect(self::STATUS)->mapWithKeys(fn ($s) => [$s => (int) ($perStatus[$s] ?? 0)])->all();
        $kategori = collect(self::KATEGORI)->mapWithKeys(fn ($k) => [$k => (int) ($perKategori[$k] ?? 0)])->all();

        return [
            'total' => $total,
            'status' => $status,
            'kategori' => $kategori,
            'ditindaklanjuti' => $total > 0 ? (int) round(100 * ($total - $status[self::STATUS_AWAL]) / $total) : null,
            'selesai' => $total > 0 ? (int) round(100 * $status['selesai'] / $total) : null,
        ];
    }
}