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
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            {{-- Include Sidebar --}}
            @include('layouts.sidebar')

            {{-- Content Area --}}
            <div class="main-content col-md-10 bg-light">
                <div class="container py-4" style="padding: 40px;">
                    @yield('content')
                </div>
            </div>

            {{-- Footer --}}
            {{-- <footer class="text-center mt-5">
                <p>&copy; 2024 INFORMATIKA ITATS</p>
            </footer> --}}
        </div>
    </div>

</body>

</html>
