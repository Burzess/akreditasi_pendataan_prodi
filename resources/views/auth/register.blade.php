<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        function togglePassword(inputId, toggleId) {
            const passwordInput = document.getElementById(inputId);
            const passwordToggle = document.getElementById(toggleId);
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
    <div class="flex w-full h-screen">
        <!-- Left Section -->
        <div class="sticky top-0 h-screen w-2/5 bg-blue-700 flex flex-col justify-center items-center text-white p-12">
            <img alt="Institute Logo" class="mb-6" height="250" src="{{ asset('Asset/img/logo_itats.webp') }}" width="200" />
            <h1 class="text-3xl font-bold">ITATS</h1>
            <h2 class="text-2xl font-semibold">Teknik Informatika</h2>
            <p class="mt-3 text-center text-orange-400 text-xl font-bold">
                Repository Laporan Evaluasi Diri
                <br />
                Program Studi Teknik Informatika
            </p>
        </div>

        <!-- Right Section -->
        <div class="overflow-y-auto max-h-screen w-3/5 bg-white rounded-lg p-12">
            <h2 class="text-3xl font-bold mb-3 text-center">
                Silahkan Daftar
            </h2>
            <hr>
            <form action="{{ url('register') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 text-lg">
                        Nama Lengkap
                    </label>
                    <input class="w-full px-4 py-3 border rounded-lg text-lg @error('name') border-red-500 @enderror" placeholder="Masukkan Nama Lengkap"
                        type="text" name="name" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-lg">
                        Alamat Email
                    </label>
                    <input class="w-full px-4 py-3 border rounded-lg text-lg @error('email') border-red-500 @enderror" placeholder="Masukkan Email"
                        type="email" name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-lg">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <input id="password" class="w-full px-4 py-3 border rounded-lg text-lg @error('password') border-red-500 @enderror" placeholder="Masukkan password"
                            type="password" name="password" required>
                        <button type="button" id="password-toggle" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-600" onclick="togglePassword('password', 'password-toggle')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-lg">
                        Konfirmasi Kata Sandi
                    </label>
                    <div class="relative">
                        <input id="password_confirmation" class="w-full px-4 py-3 border rounded-lg text-lg @error('password_confirmation') border-red-500 @enderror" placeholder="Masukkan password"
                            type="password" name="password_confirmation" required>
                        <button type="button" id="password-confirmation-toggle" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-600" onclick="togglePassword('password_confirmation', 'password-confirmation-toggle')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password_confirmation')
                        <div class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <button class="w-full bg-blue-700 text-white py-3 rounded-lg text-lg" type="submit">
                    Daftar
                </button>
                <p class="mt-6 text-center text-gray-600 text-lg">
                    Sudah punya akun?
                    <a class="text-orange-500" href="{{ route('login') }}">
                        Login sekarang
                    </a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>