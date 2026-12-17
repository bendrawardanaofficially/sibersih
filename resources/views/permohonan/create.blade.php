@extends('layout')
@section('title', 'Ajukan Permohonan')

@push('scripts')
    <script src="{{ asset('assets/formulir.js') }}" defer></script>
@endpush

@section('content')
<div class="form-layout">
    <div class="form-main">
        <div class="card">
            <p class="eyebrow">Layanan warga · Pengajuan berkas</p>
            <h1>Ajukan permohonan</h1>
            <p class="muted">Pilih jenis layanan dan isi keterangan dengan bahasa sehari-hari. Setelah dikirim, Anda langsung mendapat kode <code>PRM-</code> untuk memantau status.</p>

            @if(!empty($ulang))<div class="alert ok">Formulir terisi dari permohonan {{ $ulang->kode_lacak }} yang ditolak. Periksa dan lengkapi, lalu kirim ulang (lampiran perlu diunggah kembali).</div>@endif

            <ol class="form-steps" aria-label="Tahapan pengisian">
                <li><span>1</span>Pilih layanan</li>
                <li><span>2</span>Jelaskan kebutuhan</li>
                <li><span>3</span>Kirim &amp; simpan kode</li>
            </ol>

            <form method="post" action="{{ route('permohonan.store') }}" enctype="multipart/form-data" data-form-steps>
                @csrf
                <fieldset class="form-group" data-step>
                    <legend><span class="form-group__n">1</span> Jenis layanan</legend>
                    <label for="l">Jenis layanan</label>
                    <select id="l" name="layanan_id" required>
                        <option value="">— Pilih jenis layanan —</option>
                        @foreach($layanans as $l)
                            <option value="{{ $l->id }}" @selected(old('layanan_id', $ulang->layanan_id ?? null) == $l->id)>{{ $l->nama }} (target {{ $l->sla_hari }} hari)</option>
                        @endforeach
                    </select>
                    <small>Target hari dihitung sejak permohonan dikirim dan ikut dipublikasikan di halaman kinerja.</small>
                </fieldset>

                <fieldset class="form-group" data-step>
                    <legend><span class="form-group__n">2</span> Kebutuhan Anda</legend>
                    <label for="p">Perihal permohonan</label>
                    <input id="p" name="perihal" maxlength="150" value="{{ old('perihal', $ulang->perihal ?? '') }}" placeholder="Contoh: Pembaruan data anggota Kartu Keluarga" required>

                    <label for="u">Uraian kebutuhan (minimal 20 karakter)</label>
                    <textarea id="u" name="uraian" rows="5" minlength="20" maxlength="3000" data-counter="20" aria-describedby="hitung-u" placeholder="Jelaskan keperluan Anda secara singkat dan jelas..." required>{{ old('uraian', $ulang->uraian ?? '') }}</textarea>
                    <small id="hitung-u" class="char-count" aria-live="polite"></small>
                </fieldset>

                <fieldset class="form-group" data-step>
                    <legend><span class="form-group__n">3</span> Lampiran &amp; kirim</legend>
                    <label for="f">Lampiran pendukung (opsional · PDF/JPG/PNG, maks. 2 MB)</label>
                    <input id="f" type="file" name="lampiran" accept=".pdf,.jpg,.jpeg,.png">
                    <p class="form-submit"><button class="btn" type="submit">Kirim permohonan</button></p>
                </fieldset>
            </form>

            <div class="card-foot-links">
                <a href="{{ route('permohonan.index') }}">Lihat daftar permohonan saya</a>
                <a href="{{ route('lacak') }}">Lacak dengan kode PRM</a>
                <a href="{{ route('beranda') }}">Kembali ke beranda</a>
            </div>
        </div>
    </div>

    <aside class="form-aside" aria-label="Informasi proses">
        <div class="aside-card aside-card--dark">
            <p class="aside-card__kicker">Setelah Anda menekan kirim</p>
            <ol class="flow">
                <li><b>Diajukan</b><small>Kode PRM terbit dan blok audit pertama terkunci.</small></li>
                <li><b>Diverifikasi</b><small>Petugas memeriksa kelengkapan berkas. Jika ada yang kurang, Anda diminta mengunggah dokumen pelengkap.</small></li>
                <li><b>Diproses</b><small>Dokumen dikerjakan sesuai target hari layanan.</small></li>
                <li><b>Selesai</b><small>Status akhir tercatat dan dapat dilacak publik.</small></li>
            </ol>
        </div>
        <div class="aside-card">
            <p class="aside-card__kicker">Jaminan SiBersih</p>
            <ul class="assure">
                <li>Setiap perubahan status tercatat dalam jejak audit berantai hash.</li>
                <li>Lampiran hanya dapat dibuka oleh Anda dan petugas, dan setiap akses tercatat.</li>
                <li>Hasil pelacakan publik tidak menampilkan data pribadi.</li>
            </ul>
        </div>
    </aside>
</div>
@endsection