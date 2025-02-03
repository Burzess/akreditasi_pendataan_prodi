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
