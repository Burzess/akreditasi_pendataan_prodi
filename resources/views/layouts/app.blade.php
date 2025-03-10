<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description"
        content="Aplikasi Penyimpanan Digital Terpusat LAPORAN EVALUASI DIRI, JURUSAN TEKNIK INFORMATIKA. FAKULTAS TEKNIK ELEKTRO DAN TEKNOLOGI INFORMASI. INSTITUT TEKNOLOGI ADHI TAMA SURABAYA">
    <meta name="author" content="Mahasiswa TI ITATS angkatan 22">
    <meta name="keywords" content="repodigi">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('images/logo_itats.png') }}" type="image/png">
    <title>@yield('title', 'Aplikasi Laravel')</title>
    @vite(['resources/js/app.js', 'resources/css/dashboard.css'])
    <style>
        .menu-item {
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            background-color: #fff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: background-color 0.3s, color 0.3s, transform 0.2s;
        }

        .menu-item:hover {
            background-color: #f8b501;
            color: white;
            transform: scale(1.05);
        }

        .menu-item i {
            font-size: 30px;
            margin-bottom: 10px;
            transition: color 0.3s;
        }

        .menu-item:hover i {
            color: white;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="left-section">
            @include('layouts.sidebar')
        </div>
        <div class="right-section">
            <div class="main-content bg-light">
                @yield('content')
            </div>
        </div>
    </div>
    @yield('scripts')
    <script>
        window.onload = function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 3000);
            });
        };
    </script>
</body>

</html>
