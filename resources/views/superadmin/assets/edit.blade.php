<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Aset</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-green-50 min-h-screen">

<div class="flex">
    <aside class="w-64 bg-green-100 border-r shadow-md hidden md:block">
        <x-side-nav />
    </aside>

    <main class="flex-1 p-6">
        <h1 class="text-3xl font-extrabold text-green-800 mb-6">Edit Aset</h1>

        <form action="{{ route('superadmin.assets.update', $asset->id) }}" method="POST" enctype="multipart/form-data"
      class="space-y-4 bg-white p-6 rounded-lg shadow-md">
    @csrf
    @method('PUT')

    <div>
        <label for="nama" class="block font-semibold text-green-700">Nama Aset</label>
        <input type="text" name="nama" id="nama" value="{{ $asset->nama }}" required
               class="w-full border border-gray-300 rounded-lg px-4 py-2">
    </div>

    <div>
        <label for="kode" class="block font-semibold text-green-700">Kode Aset</label>
        <input type="text" name="kode" id="kode" value="{{ $asset->kode }}" required
               class="w-full border border-gray-300 rounded-lg px-4 py-2">
    </div>

    <div>
        <label for="jenis" class="block font-semibold text-green-700">Jenis</label>
        <select name="jenis" id="jenis" onchange="toggleFields()" required
                class="w-full border border-gray-300 rounded-lg px-4 py-2">
            <option value="fasilitas" {{ $asset->jenis === 'fasilitas' ? 'selected' : '' }}>Fasilitas</option>
            <option value="ruangan" {{ $asset->jenis === 'ruangan' ? 'selected' : '' }}>Ruangan</option>
            <option value="laboratorium" {{ $asset->jenis === 'laboratorium' ? 'selected' : '' }}>Laboratorium</option>
        </select>
    </div>

    <div id="fakultas-field" class="{{ $asset->jenis === 'ruangan' ? '' : 'hidden' }}">
        <label for="fakultas" class="block font-semibold text-green-700">Fakultas</label>
        <select name="fakultas" id="fakultas"
                class="w-full border border-gray-300 rounded-lg px-4 py-2">
            <option value="Fakultas Adab dan Bahasa" {{ $asset->fakultas === 'Fakultas Adab dan Bahasa' ? 'selected' : '' }}>Fakultas Adab dan Bahasa</option>
            <option value="Fakultas Ekonomi Dan Bisnis Islam" {{ $asset->fakultas === 'Fakultas Ekonomi Dan Bisnis Islam' ? 'selected' : '' }}>Fakultas Ekonomi Dan Bisnis Islam</option>
            <option value="Fakultas Ilmu Tarbiyah" {{ $asset->fakultas === 'Fakultas Ilmu Tarbiyah' ? 'selected' : '' }}>Fakultas Ilmu Tarbiyah</option>
            <option value="Fakultas Ushuluddin dan Dakwah" {{ $asset->fakultas === 'Fakultas Ushuluddin dan Dakwah' ? 'selected' : '' }}>Fakultas Ushuluddin dan Dakwah</option>
            <option value="Fakultas Syariah" {{ $asset->fakultas === 'Fakultas Syariah' ? 'selected' : '' }}>Fakultas Syariah</option>
        </select>
    </div>

    <div id="jenis_lab-field" class="{{ $asset->jenis === 'laboratorium' ? '' : 'hidden' }}">
        <label for="jenis_lab" class="block font-semibold text-green-700">Jenis Laboratorium</label>
        <select name="jenis_lab" id="jenis_lab"
                class="w-full border border-gray-300 rounded-lg px-4 py-2">
            <option value="Laboratorium Microteaching" {{ $asset->jenis_lab === 'Laboratorium Microteaching' ? 'selected' : '' }}>Laboratorium Microteaching</option>
            <option value="Laboratorium Bursa Efek" {{ $asset->jenis_lab === 'Laboratorium Bursa Efek' ? 'selected' : '' }}>Laboratorium Bursa Efek</option>
            <option value="Laboratorium Komputer" {{ $asset->jenis_lab === 'Laboratorium Komputer' ? 'selected' : '' }}>Laboratorium Komputer</option>
            <option value="Laboratorium Multimedia" {{ $asset->jenis_lab === 'Laboratorium Multimedia' ? 'selected' : '' }}>Laboratorium Multimedia</option>
            <option value="Laboratorium Bahasa" {{ $asset->jenis_lab === 'Laboratorium Bahasa' ? 'selected' : '' }}>Laboratorium Bahasa</option>
            <option value="Laboratorium Bimbingan dan Konseling" {{ $asset->jenis_lab === 'Laboratorium Bimbingan dan Konseling' ? 'selected' : '' }}>Laboratorium Bimbingan dan Konseling</option>
            <option value="Laboratorium Manuskrip Dan Khasanah Nusantara" {{ $asset->jenis_lab === 'Laboratorium Manuskrip Dan Khasanah Nusantara' ? 'selected' : '' }}>Laboratorium Manuskrip Dan Khasanah Nusantara</option>
            <option value="Laboratorium Jurnalistik" {{ $asset->jenis_lab === 'Laboratorium Jurnalistik' ? 'selected' : '' }}>Laboratorium Jurnalistik</option>
        </select>
    </div>

    <div>
        <label for="deskripsi" class="block font-semibold text-green-700">Deskripsi</label>
        <textarea name="deskripsi" id="deskripsi" rows="4"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2">{{ $asset->deskripsi }}</textarea>
    </div>

    <div>
        <label for="gambar" class="block font-semibold text-green-700">Gambar</label>
        <input type="file" name="gambar" id="gambar" accept="image/*" class="w-full">
        @if ($asset->gambar)
            <img src="{{ asset('storage/' . $asset->gambar) }}" alt="Gambar Aset" class="mt-2 w-48 rounded">
        @endif
    </div>

    <button type="submit"
            class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded-lg shadow">
        Update
    </button>
</form>

<script>
    function toggleFields() {
        const jenis = document.getElementById('jenis').value;
        const fakultasField = document.getElementById('fakultas-field');
        const jenisLabField = document.getElementById('jenis_lab-field');

        fakultasField.classList.add('hidden');
        jenisLabField.classList.add('hidden');

        if (jenis === 'ruangan') {
            fakultasField.classList.remove('hidden');
        } else if (jenis === 'laboratorium') {
            jenisLabField.classList.remove('hidden');
        }
    }

    window.onload = toggleFields;
</script>

    </main>
</div>

</body>
</html>
