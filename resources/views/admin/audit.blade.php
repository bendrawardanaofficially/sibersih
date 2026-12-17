@extends('layout')
@section('title','Jejak Audit')
@section('content')<h1>Jejak audit</h1>
<div class="alert {{ $valid?'ok':'err' }}" role="status">{{ $valid ? '✔ Integritas rantai hash terverifikasi: tidak ada log yang diubah atau dihapus.' : '⚠ PERINGATAN: rantai hash rusak. Ada log yang diubah/dihapus. Segera investigasi.' }}</div>
<div class="card tablewrap"><table class="table-stack"><tr><th>#</th><th>Waktu</th><th>User</th><th>Aksi</th><th>Keterangan</th><th>Hash</th></tr>
@foreach($logs as $l)<tr><td data-label="#">{{ $l->id }}</td><td data-label="Waktu"><span><span class="nowrap">{{ $l->created_at->translatedFormat('d M Y') }}</span> <span class="nowrap">{{ $l->created_at->format('H:i:s') }}</span></span></td><td data-label="User">{{ $l->user_id ?? '-' }}</td><td data-label="Aksi">{{ $l->aksi }}</td><td data-label="Keterangan">{{ $l->keterangan }}</td><td data-label="Hash"><code>{{ substr($l->hash,0,10) }}…</code></td></tr>@endforeach</table></div>
@include('partials.pager',['d'=>$logs])@endsection
