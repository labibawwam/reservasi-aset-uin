<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Aset</title>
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
        <h1 class="text-3xl font-extrabold text-green-800 mb-6">Detail Aset</h1>

        <div class="bg-white p-6 rounded-lg shadow-md max-w-xl">
            <div class="mb-4">
                <h2 class="text-xl font-semibold text-green-700">Informasi Umum</h2>
                <p><span class="font-semibold">ID:</span> {{ $asset->id }}</p>
                <p><span class="font-semibold">Nama:</span> {{ $asset->nama }}</p>
                <p><span class="font-semibold">Kode:</span> {{ $asset->kode }}</p>
                <p><span class="font-semibold">Jenis:</span> {{ ucfirst($asset->jenis) }}</p>
            </div>

            <div class="mb-4">
                <h2 class="text-xl font-semibold text-green-700">Detail Tambahan</h2>
                <p><span class="font-semibold">Fakultas:</span> {{ $asset->fakultas ?? '-' }}</p>
                <p><span class="font-semibold">Jenis Laboratorium:</span> {{ $asset->jenis_lab ?? '-' }}</p>
                <p><span class="font-semibold">Deskripsi:</span></p>
                <div class="bg-gray-100 p-3 rounded mt-1 text-gray-800">
                    {{ $asset->deskripsi ?? '-' }}
                </div>
            </div>

            @if ($asset->gambar)
                <div class="mb-4">
                    <h2 class="text-xl font-semibold text-green-700">Gambar</h2>
                    <img src="{{ asset('storage/' . $asset->gambar) }}" alt="Gambar Aset"
                         class="rounded-lg shadow mt-2 max-w-full h-auto">
                </div>
            @endif

            <div class="mt-6 flex gap-2">
                <a href="{{ route('superadmin.assets.index') }}"
                   class="inline-block bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold px-4 py-2 rounded-lg shadow transition-all">
                    Kembali
                </a>

                <a href="{{ route('superadmin.assets.edit', $asset->id) }}"
                   class="inline-block bg-blue-500 hover:bg-blue-600 text-white font-semibold px-4 py-2 rounded-lg shadow transition-all">
                    Edit Aset
                </a>
            </div>
        </div>
    </main>
</div>

</body>
</html>
