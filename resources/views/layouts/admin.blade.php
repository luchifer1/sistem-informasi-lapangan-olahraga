<!DOCTYPE html>
<html>
<head>
    <title>Admin Data Lapangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <style>
        .sidebar{
            width:250px;
            min-height:100vh;
            background:#2c3e50;
        }
        .sidebar a{
            color:white;
            text-decoration:none;
            display:block;
            padding:10px;
        }
        .sidebar a:hover{
            background:#34495e;
        }
    </style>
</head>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@yield('script')
<body>
<div class="d-flex">
    <div class="sidebar">
        <h4 class="text-white text-center py-3">SI LAPANGAN</h4>
        <a href="/dashboard">Dashboard</a>
        <a href="/lapangan">Data Lapangan</a>
        <a href="/lapangan/pdf">Export PDF</a>
        <a href="/logout">Logout</a>
    </div>

    <div class="flex-grow-1">
        <nav class="navbar navbar-light bg-light border-bottom">
            <div class="container-fluid">
                <span>Admin Panel</span>
                <span>{{ session('username') }}</span>
            </div>
        </nav>

        <div class="container mt-4">
            @yield('content')
        </div>
    </div>
</div>
</body>
</html>