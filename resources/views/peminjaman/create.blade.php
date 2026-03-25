<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Ajukan Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
</head>
<body class="bg-gray-50">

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

                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('peminjaman.index') }}" class="text-white hover:text-gray-300">Peminjaman</a>
                        <a href="{{ route('logout') }}" class="text-white hover:text-gray-300"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                            @csrf
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-white hover:text-gray-300">Login</a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <div class="max-w-2xl mx-auto p-6 bg-white shadow-md rounded-md mt-10">
        <h1 class="text-2xl font-semibold text-green-700 mb-6">Formulir Peminjaman Aset</h1>

        {{-- Tampilkan semua error validasi --}}
        @if ($errors->any())
            <div class="mb-4 text-red-600">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Dropdown Aset -->
            <div>
                <label for="asset_id" class="block font-medium text-gray-700 mb-1">Pilih Aset</label>
                <select name="asset_id" id="asset_id" class="p-2 border border-green-300 rounded-md w-full" required>
                    <option value="">-- Pilih Aset --</option>
                    @foreach ($assets as $asset)
                        <option value="{{ $asset->id }}" {{ old('asset_id') == $asset->id ? 'selected' : '' }}>
                            {{ $asset->nama }}
                        </option>
                    @endforeach
                </select>
                @error('asset_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Pinjam -->
            <div>
                <label for="tanggal_pinjam" class="block font-medium text-gray-700 mb-1">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="{{ old('tanggal_pinjam') }}"
                       class="p-2 border border-green-300 rounded-md w-full" required>
                @error('tanggal_pinjam')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Kembali -->
            <div>
                <label for="tanggal_kembali" class="block font-medium text-gray-700 mb-1">Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" id="tanggal_kembali" value="{{ old('tanggal_kembali') }}"
                       class="p-2 border border-green-300 rounded-md w-full" required>
                @error('tanggal_kembali')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Catatan -->
            <div>
                <label for="catatan" class="block font-medium text-gray-700 mb-1">Catatan</label>
                <textarea name="catatan" id="catatan" rows="3"
                          class="p-2 border border-green-300 rounded-md w-full"
                          placeholder="Tulis catatan jika diperlukan...">{{ old('catatan') }}</textarea>
            </div>

            <div>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white py-2 px-6 rounded shadow">
                    Ajukan Peminjaman
                </button>
            </div>

            <div class="mt-8">
                <a href="{{ route('peminjaman.index') }}"
                   class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-5 rounded transition duration-300">
                    ← Kembali ke Daftar
                </a>
            </div>
        </form>
    </div>

</body>
</html>
