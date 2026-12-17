<?php

namespace App\Http\Controllers;

use App\Models\LogAudit;
use App\Models\Pengaduan;
use App\Models\Permohonan;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

/** Pusat transparansi publik: integritas jejak audit & rekap pengaduan, tanpa data pribadi. */
class TransparansiController extends Controller
{
    public function index(): View
    {
        $integritas = Cache::remember('stat.integritas', 60, fn () => LogAudit::periksaRantai());
        $pengaduan = Cache::remember('stat.pengaduan', 300, fn () => Pengaduan::rekapPublik());

        $blok = LogAudit::latest('id')->take(5)->get(['id', 'aksi', 'prev_hash', 'hash', 'created_at'])->reverse()->values();

        $aktivitas = LogAudit::selectRaw('aksi, count(*) as jumlah')->groupBy('aksi')->orderByDesc('jumlah')->get()
            ->map(fn (LogAudit $log) => ['label' => $log->labelAksi(), 'jumlah' => (int) $log->jumlah]);

        $permohonan = [
            'total' => Permohonan::count(),
            'terlambat' => Permohonan::whereNotIn('status', Permohonan::STATUS_AKHIR)->whereDate('tenggat', '<', today())->count(),
        ];

        return view('transparansi', compact('integritas', 'pengaduan', 'blok', 'aktivitas', 'permohonan'));
    }
}
