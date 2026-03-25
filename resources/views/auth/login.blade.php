<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RMspace</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md border border-green-200">
        <h2 class="text-2xl font-bold text-green-700 text-center mb-6">Login ke RMspace</h2>

        <!-- Session Status -->
        @if (session('status'))
            <div class="mb-4 text-sm text-green-600">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-green-700">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                    class="mt-1 block w-full px-4 py-2 border border-green-300 rounded-md shadow-sm focus:ring-green-400 focus:border-green-400"
                    required autofocus autocomplete="username">
                @error('email')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-green-700">Password</label>
                <input id="password" type="password" name="password"
                    class="mt-1 block w-full px-4 py-2 border border-green-300 rounded-md shadow-sm focus:ring-green-400 focus:border-green-400"
                    required autocomplete="current-password">
                @error('password')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember Me -->
            <!-- <div class="flex items-center mb-4">
                <input id="remember_me" type="checkbox" name="remember"
                    class="rounded border-green-300 text-green-600 shadow-sm focus:ring-green-400">
                <label for="remember_me" class="ml-2 text-sm text-green-800">Ingat saya</label>
            </div> -->

            <!-- Forgot Password and Login Button -->
            <div class="flex flex-col sm:flex-row justify-between items-center gap-3">
                <!-- @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                        class="text-sm text-green-600 hover:text-green-800 underline">Lupa Password?</a>
                @endif -->

                <button type="submit"
                    class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md shadow focus:outline-none focus:ring-2 focus:ring-green-400">
                    Masuk
                </button>
            </div>

            <!-- Link ke halaman Daftar -->
            <div class="text-center mt-6">
                <span class="text-sm text-green-800">Belum punya akun?</span>
                <a href="{{ route('register') }}" class="text-sm text-green-600 hover:text-green-800 underline">Daftar</a>
            </div>
        </form>
    </div>
</body>
</html>
