@extends('layout')
@section('title','Kelola Pengaduan')
@section('content')<h1>Pengaduan masuk</h1>
@forelse($data as $a)<div class="card"><b>{{ $a->kode_lacak }}</b> · {{ $a->kategori }} · {{ $a->instansi }} <span class="badge b-{{ $a->status }}">{{ ucfirst($a->status) }}</span>
<p style="white-space:pre-line">{{ $a->uraian }}</p>
@if($a->sudahFinal())<p class="muted">🔒 Pengaduan selesai dan tidak dapat diubah lagi.@if($a->tanggapan) Tanggapan: {{ $a->tanggapan }}@endif</p></div>
@else<form method="post" action="{{ route('admin.pengaduan.tanggapi',$a) }}">@csrf<div class="inline"><select name="status">@foreach($a->statusTersedia() as $s)<option value="{{ $s }}" @selected($a->status===$s)>{{ $s }}</option>@endforeach</select><input name="tanggapan" maxlength="1000" placeholder="Tanggapan untuk pelapor" value="{{ $a->tanggapan }}"><button class="btn">Simpan</button></div></form>
<p class="muted" style="margin-bottom:0">Proses hanya bisa dilanjutkan ke tahap berikutnya, tidak bisa kembali.</p></div>@endif
@empty<p class="muted">Belum ada pengaduan.</p>@endforelse
@include('partials.pager',['d'=>$data])@endsection