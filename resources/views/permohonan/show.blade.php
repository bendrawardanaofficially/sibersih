@extends('layout')
@section('title',$p->kode_lacak)
@section('content')
<div class="card"><h1>{{ $p->perihal }}</h1>
<p><span class="badge b-{{ $p->status }}">{{ \App\Models\Permohonan::nama($p->status) }}</span> · <b>{{ $p->kode_lacak }}</b> · {{ $p->layanan->nama }} · target {{ $p->tenggat->translatedFormat('d M Y') }} @if($p->terlambat())<span class="late">⚠ melewati target</span>@endif</p>
<p style="white-space:pre-line">{{ $p->uraian }}</p>
@if($p->lampiran)<p><a href="{{ route('permohonan.lampiran',$p) }}">📎 Unduh lampiran</a></p>@endif
@foreach($p->berkasTambahan as $bt)<p><a href="{{ route('permohonan.berkas',[$p,$bt]) }}">📎 Berkas pelengkap: {{ $bt->nama }}</a> <span class="muted">· {{ $bt->created_at->translatedFormat('d M Y H:i') }}</span></p>@endforeach
@if(auth()->user()->isStaf())<p class="muted">Pemohon: {{ $p->user->name }} · NIK {{ $p->user->nikTersamar() }}</p>@endif</div>
@if(auth()->id()===$p->user_id && $p->menungguBerkas())
@php $minta = $p->logs->where('aksi','permohonan.status')->last(); @endphp
<div class="card"><h2 style="margin-top:0">Berkas perlu dilengkapi</h2>
<p>Petugas meminta kelengkapan dokumen.@if($minta) <b>Catatan petugas:</b> {{ \Illuminate\Support\Str::after($minta->keterangan,'Catatan: ') }}@endif</p>
<form method="post" action="{{ route('permohonan.lengkapi',$p) }}" enctype="multipart/form-data">@csrf
<label for="lf">Unggah dokumen yang kurang (PDF/JPG/PNG, maks. 2 MB per berkas, sampai 5 berkas)</label><input id="lf" type="file" name="berkas[]" accept=".pdf,.jpg,.jpeg,.png" multiple required>
<label for="lc">Catatan untuk petugas (opsional)</label><input id="lc" name="catatan" maxlength="300" value="{{ old('catatan') }}">
<p><button class="btn">Kirim berkas pelengkap</button></p></form></div>
@endif
@if(auth()->id()===$p->user_id && $p->status==='ditolak')
<div class="card"><h2 style="margin-top:0">Permohonan ditolak</h2><p>Alasan penolakan ada di riwayat proses di bawah. Anda dapat mengajukan permohonan baru dengan data yang sudah terisi.</p><p><a class="btn" href="{{ route('permohonan.create',['ulang'=>$p->kode_lacak]) }}">Ajukan ulang</a></p></div>
@endif
@if(auth()->user()->isStaf())<div class="card"><h2 style="margin-top:0">Perbarui status</h2>
@if($p->sudahFinal())<p class="muted">🔒 Permohonan sudah {{ $p->status }} dan tidak dapat diubah lagi.</p>
@else<form method="post" action="{{ route('permohonan.status',$p) }}">@csrf
<label for="s">Status</label><select id="s" name="status">@foreach($p->statusTersedia() as $s)<option value="{{ $s }}" @selected($p->status===$s)>{{ \App\Models\Permohonan::nama($s) }}</option>@endforeach</select>
<label for="c">Catatan (wajib jika ditolak atau perlu dilengkapi; tampil di linimasa publik)</label><input id="c" name="catatan" maxlength="300" value="{{ old('catatan') }}">
<p><button class="btn">Simpan</button></p></form>
<p class="muted">Proses hanya bisa dilanjutkan ke tahap berikutnya, tidak bisa kembali.</p>@endif</div>@endif
<div class="card">@include('partials.linimasa')</div>
@endsection