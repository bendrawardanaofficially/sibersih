@extends('layout')
@section('title', $judul)
@section('content')
<div class="card" style="text-align:center;padding:48px 20px"><div class="big">{{ $kode }}</div><h1>{{ $judul }}</h1><p class="muted">{{ $isi }}</p><a class="btn" href="{{ url('/') }}">Kembali ke beranda</a></div>
@endsection
