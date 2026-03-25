<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Aset</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-green-50 min-h-screen">

<div class="flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-green-100 border-r shadow-md fixed inset-y-0 left-0 top-0 hidden md:block">
        <x-side-nav />
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 p-6 md:ml-64">
        <h1 class="text-3xl font-extrabold text-green-800 mb-6">Manajemen Aset</h1>

        <!-- Tombol Tambah -->
        <a href="{{ route('superadmin.assets.create') }}"
           class="mb-6 inline-block bg-green-500 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-lg shadow transition">
           + Tambah Aset
        </a>

        <!-- Form Pencarian -->
        <form action="{{ route('superadmin.assets.index') }}" method="GET" class="flex items-center gap-2 mb-4">
            <input 
                type="text" 
                name="search" 
                placeholder="Cari aset..." 
                class="p-2 border border-green-300 rounded-md w-full max-w-xs" 
                value="{{ request()->get('search') }}"
            >
            <button 
                type="submit" 
                class="bg-green-500 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-md"
            >
                Cari
            </button>
        </form>

        @php
            $sort = request('sort');
            $direction = request('direction') === 'asc' ? 'desc' : 'asc';
        @endphp

        <!-- Tabel Aset -->
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full text-left">
                <thead class="bg-green-200 text-green-900 font-semibold">
                    <tr>
                        @foreach (['id' => 'ID', 'nama' => 'Nama', 'kode' => 'Kode', 'jenis' => 'Jenis', 'fakultas' => 'Fakultas', 'jenis_lab' => 'Laboratorium'] as $field => $label)
                            <th class="py-3 px-4">
                                <a href="{{ route('superadmin.assets.index', ['sort' => $field, 'direction' => $sort === $field ? $direction : 'asc']) }}"
                                   class="hover:underline {{ $sort === $field ? 'font-bold' : '' }}">
                                    {{ $label }}
                                </a>
                            </th>
                        @endforeach
                        <th class="py-3 px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($assets as $asset)
                        <tr class="border-b hover:bg-green-50">
                            <td class="py-2 px-4">{{ $asset->id }}</td>
                            <td class="py-2 px-4">{{ $asset->nama }}</td>
                            <td class="py-2 px-4">{{ $asset->kode }}</td>
                            <td class="py-2 px-4 capitalize">{{ $asset->jenis }}</td>
                            <td class="py-2 px-4">{{ $asset->fakultas ?? '-' }}</td>
                            <td class="py-2 px-4">{{ $asset->jenis_lab ?? '-' }}</td>
                            <td class="py-2 px-4 space-x-2">
                                <a href="{{ route('superadmin.assets.show', $asset->id) }}" class="text-green-600 hover:underline">Lihat</a>
                                <a href="{{ route('superadmin.assets.edit', $asset->id) }}" class="text-blue-600 hover:underline">Edit</a>
                                <form action="{{ route('superadmin.assets.destroy', $asset->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus aset ini?')" class="text-red-600 hover:underline">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-gray-500">Tidak ada data aset.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</div>

</body>
</html>
