<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengguna</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-green-50 min-h-screen">

    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-green-100 border-r shadow-md fixed h-screen top-0 left-0 hidden md:block">
            <x-side-nav />
        </aside>

        <!-- Konten Utama -->
        <main class="flex-1 ml-64 p-6">
            <h1 class="text-3xl font-extrabold text-green-800 mb-6">Tambah Pengguna</h1>

            <!-- Formulir Tambah Pengguna -->
            <form action="{{ route('superadmin.users.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow-md">
                @csrf

                <label for="name" class="block text-sm font-medium text-green-800">Nama</label>
                <input type="text" id="name" name="name" required class="w-full p-3 mt-2 border border-green-300 rounded-md" value="{{ old('name') }}">

                <label for="email" class="block text-sm font-medium text-green-800 mt-4">Email</label>
                <input type="email" id="email" name="email" required class="w-full p-3 mt-2 border border-green-300 rounded-md" value="{{ old('email') }}">

                <label for="password" class="block text-sm font-medium text-green-800 mt-4">Password</label>
                <input type="password" id="password" name="password" required class="w-full p-3 mt-2 border border-green-300 rounded-md">

                <label for="role" class="block text-sm font-medium text-green-800 mt-4">Role</label>
                <select name="role" id="role" required class="w-full p-3 mt-2 border border-green-300 rounded-md">
                    <option value="mahasiswa">Mahasiswa</option>
                    <option value="admin">Admin</option>
                    <option value="superadmin">Superadmin</option>
                </select>

                <button type="submit" class="w-full mt-6 bg-green-500 hover:bg-green-700 text-white font-semibold py-3 rounded-lg shadow-lg transition-all">
                    Simpan
                </button>
            </form>
        </main>
    </div>

</body>
</html>
