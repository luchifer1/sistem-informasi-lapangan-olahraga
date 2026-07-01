@extends('layouts.admin')

@section('content')

<h2 class="mb-4">Dashboard</h2>

<div class="row">

    <div class="col-md-4">
        <div class="card shadow border-0 bg-primary text-white">
            <div class="card-body">
                <h5>Total Lapangan</h5>
                <h1>{{ $total }}</h1>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow border-0 bg-success text-white">
            <div class="card-body">
                <h5>Kondisi Baik</h5>
                <h1>{{ $baik }}</h1>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow border-0 bg-warning">
            <div class="card-body">
                <h5>Perlu Perbaikan</h5>
                <h1>{{ $perbaikan }}</h1>
            </div>
        </div>
    </div>

</div>

@endsection