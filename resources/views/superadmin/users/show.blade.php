<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengguna</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-green-100 min-h-screen p-6">
     <!-- Sidebar -->
        <aside class="w-64 bg-green-100 border-r shadow-md fixed h-screen top-0 left-0 hidden md:block">
            <x-side-nav />
        </aside>
    <div class="max-w-xl mx-auto bg-green-50 border border-green-200 rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-green-800 mb-4">Detail Pengguna</h2>
        <p class="text-green-900"><strong>Nama:</strong> {{ $user->name }}</p>
        <p class="text-green-900"><strong>Email:</strong> {{ $user->email }}</p>
        <p class="text-green-900"><strong>Role:</strong> {{ $user->role }}</p>

        <a href="{{ route('superadmin.users.index') }}"
           class="mt-6 inline-block bg-green-300 hover:bg-green-400 text-green-900 font-semibold px-4 py-2 rounded shadow transition-all">
            Kembali
        </a>
    </div>
</body>
</html>
