<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

<!-- Navbar -->
<nav class="bg-green-600 p-4">
    <div class="max-w-7xl mx-auto flex items-center justify-between">
        <div class="text-white text-2xl font-semibold">
            <a href="{{ route('landing') }}" class="hover:text-gray-300">RMspace</a>
        </div>
        <div class="flex space-x-4">
            <a href="{{ route('landing') }}" class="text-white hover:text-gray-300">Beranda</a>
            <a href="{{ route('fasilitas.index') }}" class="text-white hover:text-gray-300">Fasilitas</a>
            <a href="{{ route('ruangan.index') }}" class="text-white hover:text-gray-300">Ruangan</a>
            <a href="{{ route('laboratorium.index') }}" class="text-white hover:text-gray-300">Laboratorium</a>
            
            <!-- Login dan Logout -->
            @if (Route::has('login'))
                @auth
                    <!-- Menu setelah login -->
                    <a href="{{ route('peminjaman.index') }}" class="text-white hover:text-gray-300">Peminjaman</a>
                  
                    <!-- Logout -->
                    <a href="{{ route('logout') }}" class="text-white hover:text-gray-300"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-white hover:text-gray-300">Login</a>
                @endauth
            @endif
        </div>
    </div>
</nav>

<!-- Konten -->
<main class="max-w-7xl mx-auto px-4 py-10 flex-1">
    <h1 class="text-2xl md:text-3xl font-bold text-green-600 text-center mb-8">Daftar Peminjaman Saya</h1>

    {{-- Pesan sukses --}}
    @if (session('success'))
        <div class="bg-green-500 text-white p-3 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tombol ajukan peminjaman --}}
    <div class="mb-4 text-center">
        <a href="{{ route('peminjaman.create') }}" class="bg-green-600 text-white py-2 px-4 rounded hover:bg-blue-700 transition">
            + Ajukan Peminjaman
        </a>
    </div>

    {{-- Tabel daftar peminjaman --}}
    <div class="overflow-x-auto bg-white shadow-md rounded-lg">
        <table class="min-w-full text-sm text-left whitespace-nowrap">
            <thead class="bg-green-600 text-white text-xs uppercase">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Aset</th>
                    <th class="px-4 py-3">Tanggal Pinjam</th>
                    <th class="px-4 py-3">Tanggal Kembali</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($peminjamans as $index => $peminjaman)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3">{{ $index + 1 }}</td>
                        <td class="px-4 py-3">{{ $peminjaman->asset->nama ?? 'Aset tidak ditemukan' }}</td>
                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->translatedFormat('d M Y') }}</td>
                        @php
    $color = match($peminjaman->status) {
        'menunggu' => 'bg-yellow-100 text-yellow-800',
        'disetujui' => 'bg-green-100 text-green-800',
        'ditolak' => 'bg-red-100 text-red-800',
        'dikembalikan' => 'bg-blue-100 text-blue-800',
        default => 'bg-gray-100 text-gray-800',
    };
@endphp
<td class="px-4 py-3">
    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $color }}">
        {{ ucfirst($peminjaman->status) }}
    </span>
</td>

                        <td class="px-4 py-3">
                            <a href="{{ route('peminjaman.show', $peminjaman->id) }}" class="text-blue-600 hover:underline">Lihat</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-3 text-center text-gray-500">Belum ada data peminjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>

<!-- Footer -->
<footer class="bg-green-600 text-white py-6 mt-10">
    <div class="max-w-7xl mx-auto text-center text-sm">
        <p>&copy; {{ date('Y') }} RMspace. All rights reserved.</p>
    </div>
</footer>

</body>
</html>
