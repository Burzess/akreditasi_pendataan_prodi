<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/register.css', 'resources/js/app.js'])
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
            <div class="register-box">
                <h2>Silahkan Daftar</h2>
                {{-- @if ($errors->any())
                    <div>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif --}}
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
                <div class="register-box">
                <form action="{{ url('register') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" placeholder="Masukkan Nama Lengkap" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="email" aria-describedby="emailHelp" value="{{ old('email') }}" placeholder="Masukkan Email" required>
                        @error('email')
                            <div class="text-danger" role="alert">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="password" placeholder="Masukkan password" required>
                        @error('password')
                            <div class="text-danger" role="alert">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
                        <input type="password" name="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Daftar</button>
                    <p></p>
                    <p class="register" style="font-size: medium; color:rgb(255, 137, 58);">Sudah punya akun? <a href="{{ route('login') }}">Login sekarang</a></p>
                </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
