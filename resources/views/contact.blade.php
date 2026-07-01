@extends('layouts.frontend')

@section('content')

<div class="row">

    <div class="col-md-5">
        <div class="card shadow border-0">
            <div class="card-body">

                <h3>Informasi Kontak</h3>

                <p><b>Nama :</b> Agung Pangestu</p>
                <p><b>NIM :</b> 241011750238</p>
                <p><b>Program Studi :</b> Sistem Informasi</p>
                <p><b>Universitas :</b> Universitas Pamulang</p>

                <hr>

                <p>Email : AgungUas@gmail.com</p>
                <p>WhatsApp : 088213229310</p>

            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card shadow border-0">
            <div class="card-body">

                <h3>Kirim Pesan</h3>

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="/contact/send" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Subjek</label>
                        <input type="text" name="subjek" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Pesan</label>
                        <textarea name="pesan" rows="5" class="form-control"></textarea>
                    </div>

                    <button class="btn btn-primary">Kirim Pesan</button>

                </form>

            </div>
        </div>
    </div>

</div>

@endsection