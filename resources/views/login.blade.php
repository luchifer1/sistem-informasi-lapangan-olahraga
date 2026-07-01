<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin | SI Lapangan</title>

<link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">

<style>

body{
    margin:0;
    padding:0;
    min-height:100vh;
    background:url('{{ asset('images/background.jpg') }}');
    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
    display:flex;
    justify-content:center;
    align-items:center;
}

.overlay{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.55);
}

.login-card{
    position:relative;
    z-index:10;
    width:430px;
    background:white;
    border-radius:20px;
    padding:40px;
    box-shadow:0 15px 40px rgba(0,0,0,0.3);
}

.logo{
    font-size:40px;
    text-align:center;
}

.title{
    text-align:center;
    font-weight:bold;
    margin-top:10px;
    margin-bottom:10px;
}

.subtitle{
    text-align:center;
    color:#6c757d;
    margin-bottom:30px;
}

.form-control{
    height:50px;
}

.btn-login{
    background:#0f172a;
    color:white;
    height:50px;
    border:none;
}

.btn-login:hover{
    background:#1e3a8a;
    color:white;
}

.back-link{
    text-align:center;
    margin-top:20px;
}

</style>

</head>
<body>

<div class="overlay"></div>

<div class="login-card">

    <div class="logo">🏆</div>

    <h1 class="title">SI LAPANGAN</h1>

    <p class="subtitle">
        Login Administrator
    </p>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form action="/login" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-login w-100">
            Login
        </button>

    </form>

    <hr>

    <div class="back-link">
        <a href="/" class="text-decoration-none">
            ← Kembali ke Website
        </a>
    </div>

</div>

</body>
</html>