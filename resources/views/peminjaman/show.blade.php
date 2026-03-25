<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Detail Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-green-600 p-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="text-white text-2xl font-semibold">
                <a href="{{ route('landing') }}" class="hover:text-gray-300 transition">RMspace</a>
            </div>
            <div class="flex space-x-4 text-sm font-medium">
                <a href="{{ route('landing') }}" class="text-white hover:text-gray-300 transition">Beranda</a>
                <a href="{{ route('fasilitas.index') }}" class="text-white hover:text-gray-300 transition">Fasilitas</a>
                <a href="{{ route('ruangan.index') }}" class="text-white hover:text-gray-300 transition">Ruangan</a>
                <a href="{{ route('laboratorium.index') }}" class="text-white hover:text-gray-300 transition">Laboratorium</a>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('peminjaman.index') }}" class="text-white hover:text-gray-300 transition">Peminjaman</a>
                        <a href="{{ route('logout') }}" class="text-white hover:text-gray-300 transition"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                            @csrf
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-white hover:text-gray-300 transition">Login</a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="max-w-4xl mx-auto px-4 py-10 flex-1">
        <div class="bg-white shadow-md rounded-lg p-8">
            <h1 class="text-3xl font-bold text-green-600 mb-6 border-b pb-2">📄 Detail Peminjaman</h1>

            <div class="space-y-4 text-gray-700 text-base leading-relaxed">
                <div><span class="font-semibold">📦 Asset ID:</span> {{ $peminjaman->asset_id }}</div>
                <div><span class="font-semibold">📅 Tanggal Pinjam:</span> {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->translatedFormat('d M Y') }}</div>
                <div><span class="font-semibold">📆 Tanggal Kembali:</span> {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->translatedFormat('d M Y') }}</div>
                <div><span class="font-semibold">🔖 Status:</span> {{ ucfirst($peminjaman->status) }}</div>
                <div><span class="font-semibold">📝 Catatan:</span> {{ $peminjaman->catatan ?? 'Tidak ada catatan' }}</div>
            </div>

            <div class="mt-8">
                <a href="{{ route('peminjaman.index') }}" class="inline-block bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-5 rounded transition duration-300">
                    ← Kembali ke Daftar
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-green-600 text-white py-6 mt-10">
        <div class="max-w-7xl mx-auto text-center text-sm">
            &copy; {{ date('Y') }} RMspace. All rights reserved.
        </div>
    </footer>

</body>
</html>
