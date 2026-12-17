@extends('layout')
@section('title','Permohonan')
@section('content')
<div class="inline" style="justify-content:space-between;align-items:center"><h1>{{ auth()->user()->isStaf() ? 'Semua Permohonan' : 'Permohonan Saya' }}</h1>
@unless(auth()->user()->isStaf())<a class="btn" href="{{ route('permohonan.create') }}">+ Ajukan baru</a>@endunless</div>
@if(auth()->user()->isStaf())<form method="get" class="inline" style="margin-bottom:12px"><select name="status" onchange="" style="max-width:220px"><option value="">Semua status</option>@foreach(\App\Models\Permohonan::STATUS as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ \App\Models\Permohonan::nama($s) }}</option>@endforeach</select><button class="btn alt">Saring</button></form>@endif
<div class="card tablewrap"><table class="table-stack"><tr><th>Kode</th><th>Layanan</th><th>Perihal</th><th>Status</th><th>Target</th></tr>
@forelse($data as $p)<tr><td data-label="Kode"><a href="{{ route('permohonan.show',$p) }}">{{ $p->kode_lacak }}</a></td><td data-label="Layanan">{{ $p->layanan->nama }}</td><td data-label="Perihal">{{ \Illuminate\Support\Str::limit($p->perihal,50) }}</td>
<td data-label="Status"><span class="badge b-{{ $p->status }}">{{ \App\Models\Permohonan::nama($p->status) }}</span></td><td data-label="Target" class="{{ $p->terlambat()?'late':'' }}">{{ $p->tenggat->translatedFormat('d M Y') }}{{ $p->terlambat()?' ⚠':'' }}</td></tr>
@empty<tr><td colspan="5" class="muted">Belum ada permohonan.</td></tr>@endforelse</table></div>
@include('partials.pager',['d'=>$data])
@endsection