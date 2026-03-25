<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Peminjaman Aset</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-green-50 min-h-screen">

<div class="flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-green-100 border-r shadow-md fixed top-0 left-0 h-full hidden md:block">
        <x-side-nav />
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 p-6 ml-64"> <!-- Add margin left to content for the sidebar -->
        <h1 class="text-3xl font-extrabold text-green-800 mb-6">Manajemen Peminjaman Aset</h1>

        <a href="{{ route('superadmin.peminjaman.create') }}"
           class="mb-4 inline-block bg-green-500 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-lg shadow-lg transition-all">
           Tambah Peminjaman
        </a>

        <!-- Search -->
        <div class="mb-4 flex flex-col md:flex-row md:items-center gap-2">
            <input type="text" id="searchInput" placeholder="Cari..." class="w-full md:w-1/3 px-4 py-2 border rounded-lg shadow focus:outline-none focus:ring-2 focus:ring-green-400">
            <button onclick="applySearch()" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded shadow">
                Cari
            </button>
        </div>

        <!-- Tabel Peminjaman -->
        <div class="overflow-x-auto">
            <table id="peminjamanTable" class="min-w-full bg-white rounded-lg shadow-md">
                <thead>
                    <tr class="bg-green-200 text-green-900 font-semibold cursor-pointer">
                        <th class="py-2 px-4 text-left" onclick="sortTable(0)">ID</th>
                        <th class="py-2 px-4 text-left" onclick="sortTable(1)">Nama</th>
                        <th class="py-2 px-4 text-left" onclick="sortTable(2)">Aset</th>
                        <th class="py-2 px-4 text-left" onclick="sortTable(3)">Tanggal Pinjam</th>
                        <th class="py-2 px-4 text-left" onclick="sortTable(4)">Tanggal Kembali</th>
                        <th class="py-2 px-4 text-left" onclick="sortTable(5)">Status</th>
                        <th class="py-2 px-4 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($peminjamans as $peminjaman)
                        <tr class="border-b hover:bg-green-50">
                            <td class="py-2 px-4">{{ $peminjaman->id }}</td>
                            <td class="py-2 px-4">{{ $peminjaman->user->name }}</td>
                            <td class="py-2 px-4">{{ $peminjaman->asset->nama }}</td>
                            <td class="py-2 px-4">{{ $peminjaman->tanggal_pinjam }}</td>
                            <td class="py-2 px-4">{{ $peminjaman->tanggal_kembali }}</td>
                            <td class="py-2 px-4 capitalize">
                                <span class="
                                    @if ($peminjaman->status == 'pending') text-yellow-500
                                    @elseif ($peminjaman->status == 'disetujui') text-green-500
                                    @elseif ($peminjaman->status == 'ditolak') text-red-500
                                    @else text-blue-500 @endif">
                                    {{ $peminjaman->status }}
                                </span>
                            </td>
                            <td class="py-2 px-4 space-x-2">
                                <a href="{{ route('superadmin.peminjaman.show', $peminjaman->id) }}" class="text-green-600 hover:underline">Lihat</a>
                                <a href="{{ route('superadmin.peminjaman.edit', $peminjaman->id) }}" class="text-blue-600 hover:underline">Edit</a>
                                <form action="{{ route('superadmin.peminjaman.destroy', $peminjaman->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus peminjaman ini?')" class="text-red-600 hover:underline">Hapus</button>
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
    // Fungsi pencarian
    function applySearch() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#peminjamanTable tbody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(input) ? '' : 'none';
        });
    }

    // Trigger cari saat tekan Enter
    document.getElementById('searchInput').addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            applySearch();
        }
    });

    // Fungsi sorting tabel
    let sortDirection = true;
    function sortTable(columnIndex) {
        const table = document.getElementById('peminjamanTable');
        const tbody = table.tBodies[0];
        const rows = Array.from(tbody.querySelectorAll('tr'));

        rows.sort((a, b) => {
            const aText = a.cells[columnIndex].innerText.trim().toLowerCase();
            const bText = b.cells[columnIndex].innerText.trim().toLowerCase();
            return sortDirection ? aText.localeCompare(bText) : bText.localeCompare(aText);
        });

        sortDirection = !sortDirection;
        rows.forEach(row => tbody.appendChild(row));
    }
</script>

</body>
</html>
