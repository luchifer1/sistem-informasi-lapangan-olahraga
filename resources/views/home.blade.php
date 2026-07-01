@extends('layouts.frontend')

@section('content')

<div class="p-5 rounded shadow text-white mb-5" style="background:linear-gradient(135deg,#0f172a,#2563eb);">
    <h1 class="display-4 fw-bold">Sistem Informasi Lapangan Olahraga</h1>
    <p class="lead">Temukan berbagai lapangan olahraga terbaik dengan informasi lengkap dan akurat.</p>
    <a href="/lapangan-publik" class="btn btn-warning btn-lg">Lihat Lapangan</a>
</div>

<div class="row mb-5">

    <div class="col-md-4 mb-3">
        <div class="card shadow border-0 text-center h-100">
            <div class="card-body">
                <h5 class="text-muted">Total Lapangan</h5>
                <h1 class="text-primary fw-bold">{{ $total }}</h1>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow border-0 text-center h-100">
            <div class="card-body">
                <h5 class="text-muted">Kondisi Baik</h5>
                <h1 class="text-success fw-bold">{{ $baik }}</h1>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow border-0 text-center h-100">
            <div class="card-body">
                <h5 class="text-muted">Perlu Perbaikan</h5>
                <h1 class="text-warning fw-bold">{{ $perbaikan }}</h1>
            </div>
        </div>
    </div>

</div>

<h2 class="mb-4 fw-bold">Lapangan Terbaru</h2>

<div class="row">

@foreach($lapangans as $lapangan)

<div class="col-md-4 mb-4">

    <div class="card shadow border-0 h-100">

        <img src="{{ asset('uploads/'.$lapangan->gambar) }}" style="height:220px;object-fit:cover;">

        <div class="card-body">

            <h5 class="fw-bold">{{ $lapangan->nama_lapangan }}</h5>

            <p class="text-muted mb-2">
                <i class="bi bi-geo-alt-fill"></i>
                {{ $lapangan->lokasi }}
            </p>

            <span class="badge bg-primary">
                {{ $lapangan->jenis }}
            </span>

            <span class="badge bg-success ms-1">
                {{ $lapangan->kondisi }}
            </span>

            <div class="mt-3">
                <a href="/detail-lapangan/{{ $lapangan->id }}" class="btn btn-primary btn-sm">
                    Lihat Detail
                </a>
            </div>

        </div>

    </div>

</div>

@endforeach

</div>

@endsection