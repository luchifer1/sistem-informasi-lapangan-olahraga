<!DOCTYPE html>
<html>
<head>
    <title>Data Lapangan</title>
    <style>
        table{width:100%;border-collapse:collapse;}
        table,th,td{border:1px solid black;}
        th,td{padding:8px;text-align:left;}
    </style>
</head>
<body>

<h2>Data Lapangan Olahraga</h2>

<table>
    <tr>
        <th>No</th>
        <th>ID Lapangan</th>
        <th>Nama Lapangan</th>
        <th>Jenis</th>
        <th>Lokasi</th>
        <th>Kondisi</th>
    </tr>

    @foreach($lapangans as $lapangan)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $lapangan->id_lapangan }}</td>
        <td>{{ $lapangan->nama_lapangan }}</td>
        <td>{{ $lapangan->jenis }}</td>
        <td>{{ $lapangan->lokasi }}</td>
        <td>{{ $lapangan->kondisi }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>