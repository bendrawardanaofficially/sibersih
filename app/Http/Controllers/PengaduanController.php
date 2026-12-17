<?php
namespace App\Http\Controllers;
use App\Models\{LogAudit, Pengaduan};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Cache, DB, Validator};
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PengaduanController extends Controller {
    use \App\Http\Controllers\Concerns\Aman;
    public function create() { return view('pengaduan.create'); }

    public function store(Request $r) { return $this->coba(fn () => $this->simpan($r), 'Pengaduan gagal dikirim.'); }
    private function simpan(Request $r) {
        $d = $r->validate([
            'kategori'=>['required',Rule::in(Pengaduan::KATEGORI)],
            'instansi'=>['required','string','max:120'],
            'uraian'  =>['required','string','min:30','max:3000'],
        ], [
            'kategori.required' => 'Pilih kategori pengaduan.',
            'kategori.in'       => 'Kategori pengaduan tidak valid.',
            'instansi.required' => 'Isi nama instansi atau unit terkait.',
            'instansi.max'      => 'Nama instansi maksimal 120 karakter.',
            'uraian.required'   => 'Tuliskan kronologi kejadian.',
            'uraian.min'        => 'Kronologi minimal 30 karakter agar laporan dapat ditindaklanjuti.',
            'uraian.max'        => 'Kronologi maksimal 3.000 karakter.',
        ]);
        $p = Pengaduan::create($d + ['kode_lacak'=>'ADU-'.strtoupper(Str::random(8))]);
        Cache::forget('stat.pengaduan');
        return redirect()->route('pengaduan.create')->with('kode',$p->kode_lacak);
    }

    public function lacak(Request $r) {
        if (!$r->has('kode')) {
            return view('pengaduan.lacak', [
                'a' => null,
                'kode' => '',
                'dicari' => false,
                'galat' => null,
                'salahJenis' => false,
            ]);
        }

        $kode = strtoupper(trim((string) $r->query('kode')));

        if (preg_match('/^PRM-[A-Z0-9]{8}$/', $kode)) {
            return response()->view('pengaduan.lacak', [
                'a' => null,
                'kode' => $kode,
                'dicari' => true,
                'galat' => 'Kode ini adalah kode permohonan layanan (PRM), bukan kode pengaduan anonim (ADU).',
                'salahJenis' => true,
            ], 422);
        }

        $validator = Validator::make(
            ['kode' => $kode],
            ['kode' => ['required', 'regex:/^ADU-[A-Z0-9]{8}$/']],
            [
                'kode.required' => 'Masukkan kode pengaduan yang ingin dilacak.',
                'kode.regex' => 'Format kode pengaduan harus ADU- diikuti 8 huruf atau angka, misalnya ADU-AB12CD34.',
            ]
        );

        if ($validator->fails()) {
            return response()->view('pengaduan.lacak', [
                'a' => null,
                'kode' => $kode,
                'dicari' => true,
                'galat' => $validator->errors()->first('kode'),
                'salahJenis' => false,
            ], 422);
        }

        return view('pengaduan.lacak', [
            'a' => Pengaduan::where('kode_lacak', $kode)->first(),
            'kode' => $kode,
            'dicari' => true,
            'galat' => null,
            'salahJenis' => false,
        ]);
    }

    // --- admin ---
    public function daftar() { return view('admin.pengaduan', ['data'=>Pengaduan::latest()->paginate(10)]); }
    public function tanggapi(Request $r, Pengaduan $pengaduan) { return $this->coba(fn () => $this->prosesTanggapan($r,$pengaduan), 'Tanggapan gagal disimpan.'); }
    private function prosesTanggapan(Request $r, Pengaduan $pengaduan) {
        return DB::transaction(function () use ($r, $pengaduan) {
            $pengaduan = Pengaduan::whereKey($pengaduan->id)->lockForUpdate()->firstOrFail(); // data terbaru, cegah tabrakan dua admin
            if ($pengaduan->sudahFinal()) {
                return back()->withErrors(['status'=>"Pengaduan {$pengaduan->kode_lacak} sudah selesai dan tidak dapat diubah lagi."]);
            }
            $d = $r->validate(
                ['status'=>['required',Rule::in($pengaduan->statusTersedia())],'tanggapan'=>['nullable','string','max:1000']],
                ['status.in'=>"Status tidak valid. Proses pengaduan hanya bisa dilanjutkan ke tahap berikutnya dan tidak dapat dikembalikan ke tahap sebelumnya (saat ini: {$pengaduan->status})."]
            );
            $lama = $pengaduan->status;
            $pengaduan->update($d);
            LogAudit::catat('pengaduan.ditanggapi',"Pengaduan {$pengaduan->kode_lacak}: {$lama} → {$d['status']}");
            Cache::forget('stat.pengaduan');
            return back()->with('ok','Tanggapan disimpan.');
        });
    }
    public function audit() { return view('admin.audit', ['logs'=>LogAudit::latest('id')->paginate(25),'valid'=>LogAudit::rantaiValid()]); }
}