<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/login.css', 'resources/js/app.js'])
    <title>Login Prodi</title>
</head>

<body>
    <div class="container-fluid">
        <div class="left-section">
            <div class="logo-container">
                <img class="logo_itats" style="width: 250px; height: auto;" src="Asset/Img/logo_itats.png"
                    alt="ITATS Logo" />
                <h3 style="color: white; font-weight: bold;">ITATS<br><span> Teknik Informatika</span></h3>
                <p style="font-weight:bold;">Repository Laporan Evaluasi Diri
                    <br> Program Studi Teknik Informatika
                </p>
            </div>
        </div>
        <div class="right-section">
            <div class="login-box">
                <h2>Login</h2>
                <hr>
                {{-- Alert success --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Alert error --}}
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ url('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Alamat Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="exampleInputEmail1" aria-describedby="emailHelp" value="{{ old('email') }}" placeholder="Masukkan Email">
                        @error('email')
                            <div class="text-danger" role="alert">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Kata Sandi</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="exampleInputPassword1" placeholder="Masukkan password">
                        @error('password')
                            <div class="text-danger" role="alert">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Masuk</button>
                    <p></p>
                    <p class="register" style="font-size: medium; color:gray;">Belum punya akun? <a style="font-weight: bold;" href="{{ route('register') }}">Daftar Sekarang</a></p>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
