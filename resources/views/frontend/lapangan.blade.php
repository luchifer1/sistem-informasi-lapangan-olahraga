@extends('layouts.frontend')

@section('content')

<h2>Daftar Lapangan</h2>

<div class="row">
@foreach($lapangans as $lapangan)
<div class="col-md-4 mb-3">
    <div class="card">
        <img src="{{ asset('uploads/'.$lapangan->gambar) }}" height="200">
        <div class="card-body">
            <h5>{{ $lapangan->nama_lapangan }}</h5>
            <p>{{ $lapangan->jenis }}</p>
            <a href="/detail-lapangan/{{ $lapangan->id }}" class="btn btn-primary">Detail</a>
        </div>
    </div>
</div>
@endforeach
</div>

@endsection