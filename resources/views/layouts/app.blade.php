<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Deskripsi aplikasi">
    <meta name="author" content="Nama Developer">
    <meta name="keywords" content="Laravel, Aplikasi, Bootstrap">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aplikasi Laravel')</title>
    @vite(['resources/css/dashboard.css', 'resources/js/app.js'])
    <style>
        .menu-item {
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            background-color: #fff;
            /* Warna putih */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            /* Sedikit bayangan */
            transition: background-color 0.3s, color 0.3s, transform 0.2s;
        }

        .menu-item:hover {
            background-color: #f8b501;
            /* Kuning */
            color: white;
            /* Teks berubah menjadi putih */
            transform: scale(1.05);
            /* Sedikit pembesaran */
        }

        .menu-item i {
            font-size: 30px;
            margin-bottom: 10px;
            transition: color 0.3s;
            /* Transisi warna ikon */
        }

        .menu-item:hover i {
            color: white;
            /* Ikon juga berubah menjadi putih saat hover */
        }
    </style>
</head>

<body>
    {{-- <div class="container-fluid"> --}}
        <div class="row" style="margin: 0">
            {{-- Include Sidebar --}}
            @include('layouts.sidebar')

            {{-- Content Area --}}
            <div class="main-content col-md-10 bg-light">
                <div class="container py-4" style="padding: 40px;">
                    @yield('content')
                </div>
            </div>
        </div>
    {{-- </div> --}}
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
