<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\LogAudit;
use App\Models\Pengaduan;
use App\Models\Permohonan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class PublikController extends Controller
{
    public function beranda()
    {
        $s = Cache::remember('stat.publik', 300, function () {
            $selesai = Permohonan::where('status', 'selesai')->get(['created_at', 'updated_at', 'tenggat']);
            $jumlahSelesai = $selesai->count();

            return [
                'total' => Permohonan::count(),
                'selesai' => $jumlahSelesai,
                'diproses' => Permohonan::whereIn('status', ['diajukan', 'perlu_dilengkapi', 'dilengkapi', 'diverifikasi', 'diproses'])->count(),
                'rata' => $jumlahSelesai > 0
                    ? round($selesai->avg(fn ($p) => max(0, $p->created_at->diffInSeconds($p->updated_at)) / 86400), 1)
                    : null,
                'tepat' => $jumlahSelesai > 0
                    ? (int) round($selesai->filter(fn ($p) => $p->updated_at->startOfDay()->lte($p->tenggat))->count() / $jumlahSelesai * 100)
                    : null,
            ];
        });
        $s['layanan'] = Layanan::withCount([
            'permohonans',
            'permohonans as selesai_count' => fn ($q) => $q->where('status', 'selesai'),
        ])->get();

        $integritas = Cache::remember('stat.integritas', 60, fn () => LogAudit::periksaRantai());
        $pengaduan = Cache::remember('stat.pengaduan', 300, fn () => Pengaduan::rekapPublik());

        $rantai = LogAudit::latest('id')->take(4)->get(['id', 'aksi', 'prev_hash', 'hash', 'created_at'])->reverse()->values();

        return view('beranda', compact('s', 'integritas', 'pengaduan', 'rantai'));
    }

    /** Pelacakan publik: hanya status & linimasa, tanpa data pribadi. */
    public function lacak(Request $r)
    {
        if (! $r->has('kode')) {
            return view('lacak', [
                'p' => null,
                'kode' => '',
                'dicari' => false,
                'galat' => null,
                'salahJenis' => false,
            ]);
        }

        $kode = strtoupper(trim((string) $r->query('kode')));

        if (preg_match('/^ADU-[A-Z0-9]{8}$/', $kode)) {
            return response()->view('lacak', [
                'p' => null,
                'kode' => $kode,
                'dicari' => true,
                'galat' => 'Kode ini adalah kode pengaduan anonim (ADU), bukan kode permohonan layanan (PRM).',
                'salahJenis' => true,
            ], 422);
        }

        $validator = Validator::make(
            ['kode' => $kode],
            ['kode' => ['required', 'regex:/^PRM-[A-Z0-9]{8}$/']],
            [
                'kode.required' => 'Masukkan kode permohonan yang ingin dilacak.',
                'kode.regex' => 'Format kode permohonan harus PRM- diikuti 8 huruf atau angka, misalnya PRM-AB12CD34.',
            ]
        );

        if ($validator->fails()) {
            return response()->view('lacak', [
                'p' => null,
                'kode' => $kode,
                'dicari' => true,
                'galat' => $validator->errors()->first('kode'),
                'salahJenis' => false,
            ], 422);
        }

        $p = Permohonan::with(['layanan', 'logs'])->where('kode_lacak', $kode)->first();

        return view('lacak', [
            'p' => $p,
            'kode' => $kode,
            'dicari' => true,
            'galat' => null,
            'salahJenis' => false,
        ]);
    }
}