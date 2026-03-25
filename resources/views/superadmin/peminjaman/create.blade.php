<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-green-50 min-h-screen">

<div class="flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-green-100 border-r shadow-md hidden md:block">
        <x-side-nav />
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 p-6">
        <h1 class="text-3xl font-extrabold text-green-800 mb-6">Tambah Peminjaman</h1>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <strong>Terjadi kesalahan:</strong>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('superadmin.peminjaman.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <!-- Dropdown Mahasiswa -->
                <div>
                    <label for="user_id" class="block font-medium text-gray-700">Mahasiswa</label>
                    <select name="user_id" id="user_id" class="p-2 border border-green-300 rounded-md w-full">
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Dropdown Aset -->
                <div>
                    <label for="asset_id" class="block font-medium text-gray-700">Aset</label>
                    <select name="asset_id" id="asset_id" class="p-2 border border-green-300 rounded-md w-full">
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
                    <label for="tanggal_pinjam" class="block font-medium text-gray-700">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" id="tanggal_pinjam"
                           value="{{ old('tanggal_pinjam') }}"
                           class="p-2 border border-green-300 rounded-md w-full" required>
                    @error('tanggal_pinjam')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Kembali -->
                <div>
                    <label for="tanggal_kembali" class="block font-medium text-gray-700">Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" id="tanggal_kembali"
                           value="{{ old('tanggal_kembali') }}"
                           class="p-2 border border-green-300 rounded-md w-full" required>
                    @error('tanggal_kembali')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status Peminjaman -->
                <div>
                    <label for="status" class="block font-medium text-gray-700">Status</label>
                    <select name="status" id="status" class="p-2 border border-green-300 rounded-md w-full">
                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="disetujui" {{ old('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="ditolak" {{ old('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                <!-- Catatan Peminjaman -->
                <div>
                    <label for="catatan" class="block font-medium text-gray-700">Catatan</label>
                    <textarea name="catatan" id="catatan" class="p-2 border border-green-300 rounded-md w-full" rows="3">{{ old('catatan') }}</textarea>
                </div>

                <!-- Tombol Submit -->
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('superadmin.peminjaman.index') }}" class="inline-block bg-gray-300 hover:bg-gray-400 text-white font-semibold px-4 py-2 rounded-md">Batal</a>
                    <button type="submit" class="inline-block bg-green-500 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-md">Simpan</button>
                </div>
            </div>
        </form>
    </main>
</div>

</body>
</html>
