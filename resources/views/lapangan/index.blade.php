@extends('layouts.admin')

@section('content')

<h3>Data Lapangan</h3>

<a href="/lapangan/create" class="btn btn-primary mb-3">Tambah Data</a>
<a href="/lapangan/pdf" class="btn btn-danger mb-3">Export PDF</a>

<table class="table table-bordered" id="tableLapangan">
    <thead>
        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>ID Lapangan</th>
            <th>Nama Lapangan</th>
            <th>Jenis</th>
            <th>Lokasi</th>
            <th>Kondisi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    @foreach($lapangans as $lapangan)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
                @if($lapangan->gambar)
                    <img src="{{ asset('uploads/'.$lapangan->gambar) }}" width="80" height="80">
                @else
                    <img src="https://via.placeholder.com/80" width="80">
                @endif
            </td>
            <td>{{ $lapangan->id_lapangan }}</td>
            <td>{{ $lapangan->nama_lapangan }}</td>
            <td>{{ $lapangan->jenis }}</td>
            <td>{{ $lapangan->lokasi }}</td>
            <td>{{ $lapangan->kondisi }}</td>
            <td>
                <a href="/lapangan/edit/{{ $lapangan->id }}" class="btn btn-warning btn-sm">Edit</a>
                <a href="/lapangan/delete/{{ $lapangan->id }}" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Delete</a>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

@endsection
@section('script')
<script>
$(document).ready(function(){
    $('#tableLapangan').DataTable();
});
</script>
@endsection