<!DOCTYPE html>
<html>
<head>
    <title>Sistem Informasi Lapangan Olahraga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<style>
body::before{
    content:'';
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(255,255,255,0.75);
    z-index:-1;
}
</style>
<body style="
background:url('{{ asset('images/background.jpg') }}');
background-size:cover;
background-position:center;
background-attachment:fixed;
background-repeat:no-repeat;
">

<nav class="navbar navbar-expand-lg navbar-dark shadow" style="background:#0f172a;">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">
            <i class="bi bi-trophy-fill"></i> SI Lapangan
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/lapangan-publik">Lapangan</a></li>
                <li class="nav-item"><a class="nav-link" href="/about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
                <li class="nav-item">
                    <a class="btn btn-warning ms-2" href="/login">Login Admin</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

<footer class="mt-5 text-center text-white p-4" style="background:#0f172a;">
    <h6>Sistem Informasi Lapangan Olahraga</h6>
    <small>Agung Pangestu | 241011750238 | Universitas Pamulang</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>