<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna</title>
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
            <h1 class="text-3xl font-extrabold text-green-800 mb-6">Manajemen Pengguna</h1>

            <div class="mb-4 flex flex-col gap-4">
    <a href="{{ route('superadmin.users.create') }}"
       class="w-max bg-green-500 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-lg shadow-lg transition-all">
       Tambah Pengguna
    </a>

    <!-- Form Search -->
    <form action="{{ route('superadmin.users.index') }}" method="GET" class="flex items-center space-x-2 w-full md:w-1/2">
        <input type="text" name="search" placeholder="Cari pengguna..." class="flex-1 p-2 border border-green-300 rounded-md" value="{{ request()->get('search') }}">
        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-lg shadow-md">
            Cari
        </button>
    </form>
</div>


            <div class="overflow-x-auto mt-6">
                <table id="userTable" class="w-full table-auto bg-white shadow-md rounded-lg">
                    <thead class="bg-green-100 text-green-800">
                        <tr>
                            <th class="py-3 px-4 text-left">#</th>
                            <th class="py-3 px-4 text-left cursor-pointer" data-sort="name">Nama <span class="sort-icon inline-block ml-1"></span></th>
                            <th class="py-3 px-4 text-left cursor-pointer" data-sort="email">Email <span class="sort-icon inline-block ml-1"></span></th>
                            <th class="py-3 px-4 text-left cursor-pointer" data-sort="role">Role <span class="sort-icon inline-block ml-1"></span></th>
                            <th class="py-3 px-4 text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $index => $user)
                            <tr class="border-t hover:bg-green-50">
                                <td class="py-3 px-4">{{ $index + 1 }}</td>
                                <td class="py-3 px-4 text-gray-800" data-name="{{ $user->name }}">{{ $user->name }}</td>
                                <td class="py-3 px-4 text-gray-700" data-email="{{ $user->email }}">{{ $user->email }}</td>
                                <td class="py-3 px-4 text-gray-600" data-role="{{ $user->role }}">{{ $user->role }}</td>
                                <td class="py-3 px-4 space-x-2">
                                    <a href="{{ route('superadmin.users.show', $user->id) }}" class="text-green-600 hover:underline">Lihat</a>
                                    <a href="{{ route('superadmin.users.edit', $user->id) }}" class="text-blue-600 hover:underline">Edit</a>
                                    <form action="{{ route('superadmin.users.destroy', $user->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Yakin ingin menghapus pengguna ini?')" class="text-red-600 hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script>
        document.querySelectorAll('th[data-sort]').forEach(th => {
            th.addEventListener('click', () => {
                const table = document.getElementById('userTable');
                const tbody = table.querySelector('tbody');
                const rows = Array.from(tbody.querySelectorAll('tr'));
                const sortKey = th.getAttribute('data-sort');
                const isAsc = th.classList.toggle('asc');

                // Reset all icons
                document.querySelectorAll('.sort-icon').forEach(icon => icon.textContent = '');
                const icon = th.querySelector('.sort-icon');
                icon.textContent = isAsc ? '▲' : '▼';

                // Sort baris
                rows.sort((a, b) => {
                    const aText = a.querySelector(`[data-${sortKey}]`).getAttribute(`data-${sortKey}`).toLowerCase();
                    const bText = b.querySelector(`[data-${sortKey}]`).getAttribute(`data-${sortKey}`).toLowerCase();
                    return isAsc ? aText.localeCompare(bText) : bText.localeCompare(aText);
                });

                // Render ulang
                tbody.innerHTML = '';
                rows.forEach(row => tbody.appendChild(row));
            });
        });
    </script>

</body>
</html>
