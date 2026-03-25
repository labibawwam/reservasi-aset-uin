<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Superadmin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">
    <!-- Side Navigation -->
    <div class="w-64 bg-white border-r">
        <x-side-nav />
    </div>

    <!-- Main Content -->
    <main class="flex-1 p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Dashboard Superadmin</h1>

        <!-- Informasi Tentang Dashboard -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold text-green-700 mb-4">Tentang Dashboard Ini</h2>
            <p class="text-gray-700 leading-relaxed">
                Dashboard Superadmin adalah pusat kontrol utama untuk mengelola sistem informasi peminjaman fasilitas kampus.
                Dari sini, Superadmin dapat melihat data pengguna, mengelola fasilitas, memantau status peminjaman, dan menghasilkan laporan.
            </p>
            <p class="text-gray-700 leading-relaxed mt-3">
                Fitur-fitur utama dalam dashboard ini meliputi:
            </p>
            <ul class="list-disc list-inside text-gray-700 mt-2">
                <li>Manajemen data pengguna</li>
                <li>Pengelolaan data fasilitas, ruang, dan laboratorium</li>
                <li>Persetujuan atau penolakan permintaan peminjaman</li>
                <li>Pemantauan status peminjaman secara real-time</li>
            </ul>
            <p class="text-gray-700 leading-relaxed mt-4">
                Gunakan menu navigasi di sebelah kiri untuk mulai mengakses dan mengelola berbagai fitur sistem.
            </p>
        </div>
    </main>
</div>

</body>
</html>
