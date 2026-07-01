@extends('layouts.admin')

@section('content')

<h3>Tambah Data Lapangan</h3>
@if($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="/lapangan/store" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>ID Lapangan</label>
        <input type="text" name="id_lapangan" class="form-control">
    </div>

    <div class="mb-3">
        <label>Gambar</label>
        <input type="file" name="gambar" class="form-control">
    </div>

    <div class="mb-3">
        <label>Nama Lapangan</label>
        <input type="text" name="nama_lapangan" class="form-control">
    </div>

    <div class="mb-3">
        <label>Jenis</label>
        <input type="text" name="jenis" class="form-control">
    </div>

    <div class="mb-3">
        <label>Lokasi</label>
        <input type="text" name="lokasi" class="form-control">
    </div>

    <div class="mb-3">
        <label>Kondisi</label>
        <select name="kondisi" class="form-control">
            <option>Baik</option>
            <option>Perlu Perbaikan</option>
        </select>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="/lapangan" class="btn btn-secondary">Kembali</a>

</form>

@endsection