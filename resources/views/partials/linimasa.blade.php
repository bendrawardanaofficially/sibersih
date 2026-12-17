@php
    $steps = ['diajukan','diverifikasi','diproses','selesai'];
    $i = array_search($p->status, $steps);
    $menunggu = in_array($p->status, ['perlu_dilengkapi','dilengkapi']);
    if ($menunggu) $i = 0;
@endphp
@if($p->status==='ditolak')
<p class="muted">Tahapan proses berhenti karena permohonan ditolak. Alasannya tercatat di riwayat di bawah.</p>
@else
@if($menunggu)
<p><span class="badge b-{{ $p->status }}">{{ \App\Models\Permohonan::nama($p->status) }}</span></p>
@endif
<ol class="steps" aria-label="Tahapan">@foreach($steps as $k=>$s)<li class="{{ $i!==false && $k<=$i ? 'on':'' }}">{{ ucfirst($s) }}</li>@endforeach</ol>
@endif
<h2>Riwayat proses</h2>
<ul class="tl">@foreach($p->logs as $l)<li><b>{{ $l->created_at->translatedFormat('d M Y H:i') }}</b><br>{{ $l->keterangan }}</li>@endforeach</ul>