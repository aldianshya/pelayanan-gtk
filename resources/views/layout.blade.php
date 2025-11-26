<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Pelayanan GTK</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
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

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .navbar-top {
            margin-left: 260px;
            background: white;
            padding: 15px 25px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .content-wrapper {
            margin-left: 260px;
            padding: 30px;
        }

        /* Popup container */
        #popup {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            z-index: 9999;
            opacity: 0;
            transform: translateX(100%);
            animation: slideIn 0.5s forwards;
        }

        @keyframes slideIn {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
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
    </div>

    <!-- CONTENT -->
    <div class="content-wrapper">
        @yield('content')
    </div>

    <!-- Popup centang animasi -->
    @if(session('success'))
        <div id="popup">
            <i class="bi bi-check-circle-fill" style="font-size: 24px; color: white;"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SweetAlert2 (opsional) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Popup JS -->
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            const popup = document.getElementById('popup');
            if(popup){
                setTimeout(() => {
                    popup.style.transition = 'all 0.5s';
                    popup.style.opacity = 0;
                    popup.style.transform = 'translateX(100%)';
                    setTimeout(() => popup.remove(), 500);
                }, 3000);
            }

            // SweetAlert2 juga bisa dipakai jika session success/error ada
            @if(session('success'))
                // Swal.fire({
                //     icon: 'success',
                //     title: 'Sukses!',
                //     text: '{{ session('success') }}',
                //     showConfirmButton: false,
                //     timer: 2500
                // });
            @endif
            @if(session('error'))
                // Swal.fire({
                //     icon: 'error',
                //     title: 'Error!',
                //     text: '{{ session('error') }}',
                //     showConfirmButton: false,
                //     timer: 2500
                // });
            @endif
        });
    </script>

</body>

</html>
