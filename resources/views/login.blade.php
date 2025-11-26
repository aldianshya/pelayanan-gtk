{{-- @extends('layout') --}}

{{-- @section('content') --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Pelayanan GTK</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom Dashboard Style -->
    <style>
        body {
            background: #f3f4f6;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            background: #4b49ac;
            color: white;
            position: fixed;
            padding-top: 20px;
        }

        .sidebar a {
            color: #fff;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            font-size: 15px;
        }

       
    </style>
</head>

<body>

    {{-- <!-- SIDEBAR -->
    <div class="sidebar">
        <h4 class="text-center mb-4">Pelayanan GTK</h4>

        @auth
            @if (Auth::user()->role === 'admin')
                <a href="/dashboard/admin"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="/admin/users"><i class="bi bi-people"></i> Kelola Akun Sekolah</a>
                <a href="/admin/layanan"><i class="bi bi-folder-check"></i> Proses Layanan</a>
            @elseif(Auth::user()->role === 'sekolah')
                <a href="/dashboard/sekolah/dashboard"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="/sekolah/layanan"><i class="bi bi-file-earmark-plus"></i> Pengajuan Layanan</a>
            @endif
            <a href="/logout" class="mt-3"><i class="bi bi-box-arrow-left"></i> Logout</a>
        @endauth
    </div>

    <!-- NAVBAR -->
    <div class="navbar-top d-flex justify-content-between">
        <div></div>
        @auth
            <div class="fw-bold">{{ Auth::user()->name }} ({{ Auth::user()->role }})</div>
        @endauth
    </div> --}}

    <!-- CONTENT -->
    <div class="content-wrapper">
        <div class="d-flex justify-content-center align-items-center vh-100">
            <div class="card p-4 shadow" style="width: 400px;">
                <div class="text-center mb-3">
                    <h4>Selamat Datang Di Pelayanan Guru dan Tenaga Kependidikan</h4>
                    <img src="{{ asset('images/disdik.png') }}" ... >

                </div>

                <form method="POST" action="/login">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-control"
                            placeholder="aa@gmail.com" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password
                            {{-- <a href="#" class="float-end small">Forgot?</a> --}}
                        </label>
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="********" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mb-3">Login</button>
                </form>

                {{-- <div class="text-center">
                    <a href="/register" class="small">Don't have an account? Create Account</a><br>
                    <a href="/" class="small">Cancel and return to website</a>
                </div> --}}
            </div>
        </div>
    </div>

</body>

</html>


{{-- @endsection --}}
