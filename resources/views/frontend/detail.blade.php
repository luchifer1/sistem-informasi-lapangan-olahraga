@extends('layouts.frontend')

@section('content')

<div class="card">
    <img src="{{ asset('uploads/'.$lapangan->gambar) }}" class="card-img-top">
    <div class="card-body">
        <h3>{{ $lapangan->nama_lapangan }}</h3>
        <p><b>ID Lapangan:</b> {{ $lapangan->id_lapangan }}</p>
        <p><b>Jenis:</b> {{ $lapangan->jenis }}</p>
        <p><b>Lokasi:</b> {{ $lapangan->lokasi }}</p>
        <p><b>Kondisi:</b> {{ $lapangan->kondisi }}</p>
    </div>
</div>

@endsection