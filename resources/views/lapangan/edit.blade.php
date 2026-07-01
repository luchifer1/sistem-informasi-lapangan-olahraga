@extends('layouts.admin')

@section('content')
<h3>Edit Data Lapangan</h3>

@if($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="/lapangan/update/{{ $lapangan->id }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3"><label>ID Lapangan</label><input type="text" name="id_lapangan" value="{{ $lapangan->id_lapangan }}" class="form-control"></div>

    <div class="mb-3"><label>Gambar</label><input type="file" name="gambar" class="form-control"></div>

    <div class="mb-3"><label>Nama Lapangan</label><input type="text" name="nama_lapangan" value="{{ $lapangan->nama_lapangan }}" class="form-control"></div>

    <div class="mb-3"><label>Jenis</label><input type="text" name="jenis" value="{{ $lapangan->jenis }}" class="form-control"></div>

    <div class="mb-3"><label>Lokasi</label><input type="text" name="lokasi" value="{{ $lapangan->lokasi }}" class="form-control"></div>

    <div class="mb-3">
        <label>Kondisi</label>
        <select name="kondisi" class="form-control">
            <option {{ $lapangan->kondisi=='Baik'?'selected':'' }}>Baik</option>
            <option {{ $lapangan->kondisi=='Perlu Perbaikan'?'selected':'' }}>Perlu Perbaikan</option>
        </select>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="/lapangan" class="btn btn-secondary">Kembali</a>
</form>
@endsection