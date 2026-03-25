<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Peminjaman Ruangan</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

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
    <main class="flex-1 max-w-7xl mx-auto px-4 py-10">
        <h1 class="text-2xl md:text-3xl font-bold text-green-600 text-center mb-8">Daftar Peminjaman Ruangan</h1>

        <div class="overflow-auto bg-white shadow-md rounded-lg">
            <table class="min-w-full text-sm text-left whitespace-nowrap">
                <thead class="bg-green-600 text-white text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">Nama Peminjam</th>
                        <th class="px-4 py-3">Nama Ruangan</th>
                        <th class="px-4 py-3">Fakultas</th>
                        <th class="px-4 py-3">Tanggal Pinjam</th>
                        <th class="px-4 py-3">Tanggal Kembali</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @php
                        $filtered = $ruanganDipinjam->filter(fn($item) => $item->status !== 'selesai');
                    @endphp

                    @forelse ($filtered as $item)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3">{{ $item->user->name }}</td>
                            <td class="px-4 py-3">{{ $item->asset->nama }}</td>
                            <td class="px-4 py-3">{{ $item->asset->fakultas ?? '-' }}</td>
                            <td class="px-4 py-3">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-3">{{ \Carbon\Carbon::parse($item->tanggal_kembali)->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $color = match($item->status) {
                                        'menunggu' => 'bg-yellow-100 text-yellow-800',
                                        'disetujui' => 'bg-green-100 text-green-800',
                                        'ditolak' => 'bg-red-100 text-red-800',
                                        'dikembalikan' => 'bg-blue-100 text-blue-800',
                                        default => 'bg-gray-100 text-gray-800',
                                    };
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $color }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-3 text-center text-gray-500">Belum ada peminjaman ruangan.</td>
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
