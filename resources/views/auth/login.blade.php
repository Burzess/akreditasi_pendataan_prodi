<!DOCTYPE html>
<html>

<head>
    <title>Login Page</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.getElementById('password-toggle');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordToggle.innerHTML = '<i class="fas fa-eye-slash"></i>';
            } else {
                passwordInput.type = 'password';
                passwordToggle.innerHTML = '<i class="fas fa-eye"></i>';
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
</head>

<body class="bg-blue-700 flex items-center justify-center min-h-screen">
    <div class="flex flex-col md:flex-row bg-blue-700 overflow-hidden w-full h-auto md:h-4/5">
        {{-- Left Section --}}
        <div class="text-white p-12 flex flex-col items-center justify-center md:w-2/5">
            <img alt="Institute Logo" class="mb-6" height="250" src="{{ asset('Asset/img/logo_itats.webp') }}" width="200" />
            <h1 class="text-3xl font-bold">ITATS</h1>
            <h2 class="text-2xl font-semibold">Teknik Informatika</h2>
            <p class="mt-3 text-center text-orange-400 text-xl font-bold">
                Repository Laporan Evaluasi Diri
                <br />
                Program Studi Teknik Informatika
            </p>
        </div>
        {{-- Right Section --}}
        <div class="p-12 md:w-1/2 bg-white rounded-lg w-full">
            <h2 class="text-3xl font-bold mb-3 text-center">Login</h2>
            <hr>
            <form action="{{ url('login') }}" method="POST" class="mt-3">
                @csrf
                <div class="mb-6">
                    <label class="block text-gray-700 text-lg">Alamat Email</label>
                    <input class="w-full px-4 py-3 border rounded-lg text-lg @error('email') border-red-500 @enderror" placeholder="Masukkan Email"
                        type="email" name="email" value="{{ old('email') }}" required />
                    @error('email')
                        <div class="text-red-500 text-sm mt-2">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-8">
                    <div class="flex justify-between items-center">
                        <label class="block text-gray-700 text-lg">Kata Sandi</label>
                        <a class="text-orange-500 text-sm" href="{{ route('password.request') }}">Lupa Password?</a>
                    </div>
                    <div class="relative">
                        <input id="password" class="w-full px-4 py-3 border rounded-lg text-lg @error('password') border-red-500 @enderror" placeholder="Masukkan password"
                            type="password" name="password" required />
                        <button type="button" id="password-toggle" class="absolute inset-y-0 right-2 flex items-center pr-3 text-gray-600" onclick="togglePassword()">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="text-red-500 text-sm mt-2">{{ $message }}</div>
                    @enderror
                </div>
                <button class="w-full bg-blue-700 text-white py-3 rounded-lg text-lg" type="submit">Masuk</button>
            </form>
            <p class="mt-6 text-center text-gray-600 text-lg">
                Belum punya akun?
                <a class="text-orange-500" href="{{ route('register')}}">Daftar Sekarang</a>
            </p>
        </div>
    </div>
</body>

</html>