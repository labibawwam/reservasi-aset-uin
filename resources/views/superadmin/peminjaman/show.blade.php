<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Peminjaman Aset</title>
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
        <h1 class="text-3xl font-extrabold text-green-800 mb-6">Detail Peminjaman Aset</h1>

        <!-- Tombol Kembali -->
        <a href="{{ route('superadmin.peminjaman.index') }}"
           class="mb-4 inline-block bg-gray-500 hover:bg-gray-700 text-white font-semibold px-4 py-2 rounded-lg shadow-lg transition-all">
           Kembali
        </a>

        <!-- Detail Peminjaman -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <div class="mb-4">
                <strong>ID Peminjaman:</strong> {{ $peminjaman->id }}
            </div>
            <div class="mb-4">
                <strong>Nama Mahasiswa:</strong> {{ $peminjaman->user->name }}
            </div>
            <div class="mb-4">
                <strong>Nama Aset:</strong> {{ $peminjaman->asset->nama }}
            </div>
            <div class="mb-4">
                <strong>Tanggal Pinjam:</strong> {{ $peminjaman->tanggal_pinjam }}
            </div>
            <div class="mb-4">
                <strong>Tanggal Kembali:</strong> {{ $peminjaman->tanggal_kembali }}
            </div>
            <div class="mb-4">
                <strong>Status:</strong> {{ ucfirst($peminjaman->status) }}
            </div>
            <div class="mb-4">
                <strong>Catatan:</strong> {{ $peminjaman->catatan ?? 'Tidak ada catatan' }}
            </div>
        </div>
    </main>
</div>

</body>
</html>
