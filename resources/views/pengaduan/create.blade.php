@extends('layout')
@section('title', 'Pengaduan Anonim')

@push('scripts')
    <script src="{{ asset('assets/formulir.js') }}" defer></script>
@endpush

@section('content')
<div class="form-layout">
    <div class="form-main">
        @if(session('kode'))
            <div class="card receipt-banner" role="status">
                <p class="eyebrow">Pengaduan anonim tercatat</p>
                <h1>Laporan diterima ✔</h1>
                <p>Simpan kode berikut. Hanya kode ini yang dapat digunakan untuk memantau tindak lanjut laporan Anda:</p>
                <div class="kode">{{ session('kode') }}</div>
                <p class="muted">Kami tidak menyimpan identitas, akun, maupun alamat IP Anda.</p>
                <p><a class="btn alt" href="{{ route('pengaduan.lacak', ['kode' => session('kode')]) }}">Cek status laporan ini →</a></p>
            </div>
        @endif

        <div class="card">
            <p class="eyebrow">Laporan anonim · Tanpa login</p>
            <h1>Lapor dugaan korupsi atau pungli</h1>
            <p class="muted">Tanpa akun dan tanpa pencatatan identitas. Setelah mengirim, Anda menerima kode <code>ADU-</code> untuk memantau tanggapan.</p>

            <ol class="form-steps" aria-label="Tahapan pelaporan">
                <li><span>1</span>Pilih kategori</li>
                <li><span>2</span>Ceritakan kejadian</li>
                <li><span>3</span>Kirim &amp; simpan kode</li>
            </ol>

            <form method="post" action="{{ route('pengaduan.store') }}" data-form-steps>
                @csrf
                <fieldset class="form-group" data-step>
                    <legend><span class="form-group__n">1</span> Jenis pelanggaran</legend>
                    <label for="k">Kategori dugaan pelanggaran</label>
                    <select id="k" name="kategori" required>
                        @foreach(\App\Models\Pengaduan::KATEGORI as $k)
                            <option @selected(old('kategori') === $k)>{{ $k }}</option>
                        @endforeach
                    </select>

                    <label for="i">Instansi / unit terkait</label>
                    <input id="i" name="instansi" maxlength="120" value="{{ old('instansi') }}" placeholder="Contoh: Loket KTP" required>
                </fieldset>

                <fieldset class="form-group" data-step>
                    <legend><span class="form-group__n">2</span> Kronologi</legend>
                    <label for="u">Kronologi kejadian (minimal 30 karakter)</label>
                    <textarea id="u" name="uraian" rows="6" minlength="30" maxlength="3000" data-counter="30" aria-describedby="hitung-u" placeholder="Ceritakan waktu, lokasi, dan kejadian secara singkat dan jelas..." required>{{ old('uraian') }}</textarea>
                    <small id="hitung-u" class="char-count" aria-live="polite"></small>
                </fieldset>

                <fieldset class="form-group" data-step>
                    <legend><span class="form-group__n">3</span> Kirim</legend>
                    <p class="muted form-group__note">Isi laporan disimpan terenkripsi. Hindari menuliskan nama atau nomor telepon Anda sendiri.</p>
                    <p class="form-submit"><button class="btn" type="submit">Kirim laporan anonim</button></p>
                </fieldset>
            </form>
        </div>
    </div>

    <aside class="form-aside" aria-label="Perlindungan pelapor dan pelacakan">
        <div class="aside-card aside-card--dark">
            <p class="aside-card__kicker">Perlindungan pelapor</p>
            <ul class="assure assure--dark">
                <li>Tanpa akun, tanpa alamat IP.</li>
                <li>Isi laporan dienkripsi di basis data.</li>
                <li>Publik hanya melihat angka agregat, bukan isi laporan.</li>
            </ul>
            <ol class="flow">
                <li><b>Diterima</b><small>Kode ADU terbit.</small></li>
                <li><b>Ditelaah</b><small>Inspektorat memeriksa laporan.</small></li>
                <li><b>Ditindaklanjuti</b><small>Tanggapan dikirim lewat kode.</small></li>
                <li><b>Selesai</b><small>Laporan dikunci.</small></li>
            </ol>
        </div>

        <div class="aside-card" id="pelacakan-pengaduan">
            <p class="aside-card__kicker">Pelacakan laporan · Kode ADU</p>
            <h2 id="judul-pelacakan" class="aside-card__title">Sudah punya kode pengaduan?</h2>
            <p class="muted">Masukkan kode berawalan <code>ADU-</code> untuk melihat status penelaahan dan tanggapan inspektorat.</p>
            <form method="get" action="{{ route('pengaduan.lacak') }}" aria-labelledby="judul-pelacakan">
                <label for="kode-pengaduan">Kode pengaduan</label>
                <input id="kode-pengaduan" name="kode" value="{{ old('kode') }}"
                       placeholder="Contoh: ADU-AB12CD34"
                       aria-describedby="petunjuk-kode" autocapitalize="characters" autocomplete="off" spellcheck="false" required>
                <small id="petunjuk-kode" class="muted">Format kode: <code>ADU-</code> diikuti 8 huruf atau angka, misalnya <code>ADU-AB12CD34</code>.</small>
                <p class="form-submit"><button class="btn alt" type="submit">Lacak pengaduan</button></p>
            </form>
            <div class="card-foot-links">
                <a href="{{ route('lacak') }}">Melacak permohonan (kode PRM)?</a>
                <a href="{{ route('permohonan.create') }}">Ajukan permohonan layanan</a>
            </div>
        </div>
    </aside>
</div>
@endsection
