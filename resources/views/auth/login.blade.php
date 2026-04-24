<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BloodConnect</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-red-50">

<div class="min-h-screen flex items-center justify-center p-6">
    <div class="flex flex-col md:flex-row bg-white rounded-3xl shadow-2xl overflow-hidden w-full max-w-6xl">

        <!-- KIRI -->
        <div class="bg-red-600 md:w-2/5 p-10 text-white flex flex-col justify-center">
            <h1 class="text-4xl font-black mb-6 leading-tight">
                Selamat Datang Kembali 👋
            </h1>
            <p class="mb-8 text-red-100">
                Masuk untuk melanjutkan kontribusi kamu dalam menyelamatkan nyawa melalui donor darah.
            </p>

            <ul class="space-y-3 text-red-100 text-sm">
                <li>✔ Akses dashboard donor</li>
                <li>✔ Notifikasi permintaan darah</li>
                <li>✔ Riwayat aktivitas</li>
            </ul>
        </div>

        <!-- KANAN -->
        <div class="md:w-3/5 p-10">
            <a href="/" class="text-sm text-gray-500 hover:text-red-600 font-bold">
                ← Kembali ke Beranda
            </a>

            <h2 class="text-3xl font-black text-gray-800 mt-4 mb-2">
                Login Akun
            </h2>
            <p class="text-gray-500 mb-6">Masukkan email dan password kamu</p>

            <!-- STATUS -->
            @if (session('status'))
                <div class="mb-4 text-green-600 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- EMAIL -->
                <div class="mb-4">
                    <label class="block text-sm font-bold mb-1">Email</label>
                    <input type="email" name="email"
                        class="w-full p-3 rounded-xl border bg-gray-50 focus:ring-2 focus:ring-red-500"
                        value="{{ old('email') }}" required autofocus>
                    
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- PASSWORD -->
                <div class="mb-4">
                    <label class="block text-sm font-bold mb-1">Password</label>
                    <input type="password" name="password"
                        class="w-full p-3 rounded-xl border bg-gray-50 focus:ring-2 focus:ring-red-500"
                        required>

                    @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- REMEMBER -->
                <div class="flex items-center justify-between mb-4 text-sm">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="remember">
                        Remember me
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-red-600 hover:underline">
                            Lupa password?
                        </a>
                    @endif
                </div>

                <!-- BUTTON -->
                <button type="submit"
                    class="w-full bg-red-600 text-white py-3 rounded-xl font-bold hover:bg-red-700 transition">
                    Login
                </button>

                <!-- REGISTER -->
                <p class="text-sm text-center mt-6 text-gray-500">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-red-600 font-bold">
                        Daftar di sini
                    </a>
                </p>
            </form>
        </div>

    </div>
</div>

</body>
</html>