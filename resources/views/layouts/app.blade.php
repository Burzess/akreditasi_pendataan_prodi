<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Deskripsi aplikasi">
    <meta name="author" content="Nama Developer">
    <meta name="keywords" content="Laravel, Aplikasi, Bootstrap">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aplikasi Laravel')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-Fo3rlrZj/k7ujTnH/PRb1ZB8MZ3vP2dH/CFOjZC+TivRTr5YfNU5b6L5ZSB8VqcrMbskq+KpjBnpG1M57oxPtw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
