<?php
namespace App\Http\Controllers;
use App\Models\{BerkasTambahan, Layanan, LogAudit, Permohonan};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Cache, DB, Storage};
use Illuminate\Support\Str;
use Illuminate\Validation\{Rule, ValidationException};

class PermohonanController extends Controller {
    use \App\Http\Controllers\Concerns\Aman;
    public function index(Request $r) {
        $q = Permohonan::with('layanan')->latest();
        if (auth()->user()->isStaf()) {
            $q->with('user')->when($r->status, fn ($x) => $x->where('status', $r->status));
        } else $q->where('user_id', auth()->id());
        return view('permohonan.index', ['data'=>$q->paginate(10)->withQueryString()]);
    }

    public function create(Request $r) {
        // "Ajukan ulang": isi formulir dari permohonan milik sendiri yang ditolak
        $ulang = $r->query('ulang')
            ? Permohonan::where('kode_lacak', (string) $r->query('ulang'))->where('user_id', auth()->id())->where('status', 'ditolak')->first()
            : null;
        return view('permohonan.create', ['layanans'=>Layanan::orderBy('nama')->get(), 'ulang'=>$ulang]);
    }

    public function store(Request $r) { return $this->coba(fn () => $this->simpan($r), 'Permohonan gagal dikirim.'); }
    private function simpan(Request $r) {
        $d = $r->validate([
            'layanan_id' => ['required','integer','exists:layanans,id'],
            'perihal'    => ['required','string','max:150'],
            'uraian'     => ['required','string','min:20','max:3000'],
            'lampiran'   => ['nullable','file','mimes:pdf,jpg,jpeg,png','max:2048'],
        ], [
            'layanan_id.required' => 'Pilih jenis layanan terlebih dahulu.',
            'layanan_id.exists'   => 'Jenis layanan yang dipilih tidak ditemukan.',
            'perihal.required'    => 'Isi perihal permohonan.',
            'perihal.max'         => 'Perihal maksimal 150 karakter.',
            'uraian.required'     => 'Isi uraian permohonan.',
            'uraian.min'          => 'Uraian permohonan minimal 20 karakter.',
            'uraian.max'          => 'Uraian permohonan maksimal 3.000 karakter.',
            'lampiran.mimes'      => 'Lampiran harus berformat PDF, JPG, JPEG, atau PNG.',
            'lampiran.max'        => 'Ukuran lampiran maksimal 2 MB.',
        ]);
        $l = Layanan::findOrFail($d['layanan_id']);
        $path = $r->hasFile('lampiran') ? $r->file('lampiran')->store('lampiran','local') : null;
        try { $p = DB::transaction(function () use ($d,$l,$path) {
            $p = Permohonan::create([
                'kode_lacak'=>'PRM-'.strtoupper(Str::random(8)), 'user_id'=>auth()->id(), 'layanan_id'=>$l->id,
                'perihal'=>$d['perihal'], 'uraian'=>$d['uraian'], 'tenggat'=>now()->addDays($l->sla_hari),
                'lampiran'=>$path,
            ]);
            LogAudit::catat('permohonan.dibuat',"Permohonan {$p->kode_lacak} diajukan (target {$l->sla_hari} hari)",$p->id);
            return $p;
        }); } catch (\Throwable $e) { if ($path) Storage::disk('local')->delete($path); throw $e; } // bersihkan berkas yatim
        Cache::forget('stat.publik');
        return redirect()->route('permohonan.show',$p)->with('ok',"Permohonan terkirim. Simpan kode pelacakan: {$p->kode_lacak}");
    }

    public function show(Permohonan $permohonan) {
        $this->izin($permohonan);
        $permohonan->load(['layanan','logs','user','berkasTambahan']);
        return view('permohonan.show', ['p'=>$permohonan]);
    }

    public function lampiran(Permohonan $permohonan) {
        $this->izin($permohonan); abort_unless($permohonan->lampiran && Storage::disk('local')->exists($permohonan->lampiran), 404, 'Berkas tidak ditemukan.');
        LogAudit::catat('lampiran.diakses','Lampiran dibuka',$permohonan->id);
        return Storage::disk('local')->download($permohonan->lampiran);
    }

    public function ubahStatus(Request $r, Permohonan $permohonan) { return $this->coba(fn () => $this->prosesStatus($r,$permohonan), 'Status gagal diperbarui.'); }
    private function prosesStatus(Request $r, Permohonan $permohonan) {
        $hasil = DB::transaction(function () use ($r, $permohonan) {
            $permohonan = Permohonan::whereKey($permohonan->id)->lockForUpdate()->firstOrFail(); // data terbaru, cegah tabrakan dua petugas
            if ($permohonan->sudahFinal()) {
                return back()->withErrors(['status'=>"Permohonan {$permohonan->kode_lacak} sudah {$permohonan->status} dan tidak dapat diubah lagi."]);
            }
            $d = $r->validate(
                ['status'=>['required',Rule::in($permohonan->statusTersedia())],'catatan'=>['nullable','string','max:300','required_if:status,ditolak,perlu_dilengkapi']],
                ['catatan.required_if'=>'Catatan wajib diisi saat status ditolak atau perlu dilengkapi (jelaskan alasan atau dokumen yang kurang).',
                 'status.in'=>"Status tidak valid. Proses permohonan hanya bisa dilanjutkan ke tahap berikutnya dan tidak dapat dikembalikan ke tahap sebelumnya (saat ini: {$permohonan->status})."]
            );
            $lama = $permohonan->status; $permohonan->update(['status'=>$d['status']]);
            LogAudit::catat('permohonan.status',"Status ".Permohonan::nama($lama)." → ".Permohonan::nama($d['status']).(!empty($d['catatan'])?". Catatan: {$d['catatan']}":''),$permohonan->id);
            return back()->with('ok','Status diperbarui dan tercatat di jejak audit.');
        });
        Cache::forget('stat.publik');
        return $hasil;
    }

    /** Pemohon mengunggah berkas pelengkap ketika petugas meminta kekurangan dokumen. Lampiran awal tetap utuh. */
    public function lengkapi(Request $r, Permohonan $permohonan) { return $this->coba(fn () => $this->prosesLengkapi($r,$permohonan), 'Berkas gagal dikirim.'); }
    private function prosesLengkapi(Request $r, Permohonan $permohonan) {
        abort_unless(auth()->id() === $permohonan->user_id, 403);
        $r->validate(
            ['berkas'=>['required','array','min:1','max:5'],'berkas.*'=>['file','mimes:pdf,jpg,jpeg,png','max:2048'],'catatan'=>['nullable','string','max:300']],
            ['berkas.required'=>'Pilih minimal satu berkas pelengkap.','berkas.array'=>'Pilih minimal satu berkas pelengkap.','berkas.max'=>'Maksimal 5 berkas sekali kirim.',
             'berkas.*.mimes'=>'Setiap berkas harus berformat PDF, JPG, JPEG, atau PNG.','berkas.*.max'=>'Ukuran setiap berkas maksimal 2 MB.',
             'berkas.*.file'=>'Berkas gagal diunggah, coba pilih ulang.','berkas.*.uploaded'=>'Berkas gagal diunggah, coba pilih ulang.']
        );
        $simpan = [];
        try {
            foreach ($r->file('berkas') as $f) {
                $simpan[] = ['path'=>$f->store('lampiran','local'), 'nama'=>Str::limit(basename($f->getClientOriginalName()), 120, '')];
            }
            DB::transaction(function () use ($permohonan, $simpan, $r) {
                $p = Permohonan::whereKey($permohonan->id)->lockForUpdate()->firstOrFail(); // data terbaru
                if (!$p->menungguBerkas()) {
                    throw ValidationException::withMessages(['berkas'=>'Permohonan ini tidak sedang meminta kelengkapan berkas.']);
                }
                foreach ($simpan as $b) $p->berkasTambahan()->create($b);
                $p->update(['status'=>'dilengkapi']);
                $cat = trim((string) $r->input('catatan'));
                LogAudit::catat('permohonan.dilengkapi', 'Pemohon mengunggah '.count($simpan).' berkas pelengkap'.($cat !== '' ? ". Catatan: {$cat}" : ''), $p->id);
            });
        } catch (\Throwable $e) {
            foreach ($simpan as $b) Storage::disk('local')->delete($b['path']); // bersihkan berkas yatim
            throw $e;
        }
        Cache::forget('stat.publik');
        return back()->with('ok','Berkas pelengkap terkirim. Petugas akan memeriksanya kembali.');
    }

    public function berkas(Permohonan $permohonan, BerkasTambahan $berkas) {
        $this->izin($permohonan);
        abort_unless($berkas->permohonan_id === $permohonan->id && Storage::disk('local')->exists($berkas->path), 404, 'Berkas tidak ditemukan.');
        LogAudit::catat('lampiran.diakses','Berkas pelengkap dibuka',$permohonan->id);
        return Storage::disk('local')->download($berkas->path, $berkas->nama);
    }

    private function izin(Permohonan $p): void {
        abort_unless(auth()->id() === $p->user_id || auth()->user()->isStaf(), 403);
    }
}