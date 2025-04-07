<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-blue-700 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-lg p-12">
        <h2 class="text-3xl font-bold mb-3 text-center">Reset Password</h2>
        <form action="{{ url('reset-password') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="mb-4">
                <label class="block text-gray-700 text-lg">Email Address</label>
                <input class="w-full px-4 py-3 border rounded-lg text-lg" type="email" name="email" required />
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-lg">New Password</label>
                <input class="w-full px-4 py-3 border rounded-lg text-lg" type="password" name="password" required />
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-lg">Confirm Password</label>
                <input class="w-full px-4 py-3 border rounded-lg text-lg" type="password" name="password_confirmation" required />
            </div>
            <button class="w-full bg-blue-700 text-white py-3 rounded-lg text-lg" type="submit">Reset Password</button>
        </form>
    </div>
</body>
</html> 