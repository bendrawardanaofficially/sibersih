<a href="{{ route('permohonan.index') }}" @if(request()->routeIs('permohonan.index')) aria-current="page" @endif>
    {{ auth()->user()->isStaf() ? 'Semua permohonan' : 'Permohonan saya' }}
</a>
@if(auth()->user()->role === 'admin')
    <a href="{{ route('admin.pengaduan') }}" @if(request()->routeIs('admin.pengaduan')) aria-current="page" @endif>Kelola pengaduan</a>
    <a href="{{ route('admin.audit') }}" @if(request()->routeIs('admin.audit')) aria-current="page" @endif>Jejak audit</a>
@endif
<form method="post" action="{{ route('keluar') }}">
    @csrf
    <button type="submit">Keluar ({{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }})</button>
</form>
