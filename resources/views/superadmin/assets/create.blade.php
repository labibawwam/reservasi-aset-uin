<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Aset</title>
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
        <h1 class="text-3xl font-extrabold text-green-800 mb-6">Tambah Aset</h1>

        <form action="{{ route('superadmin.assets.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label for="nama" class="block text-sm font-medium text-gray-700">Nama Aset</label>
                <input type="text" name="nama" id="nama" class="mt-1 p-2 w-full border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="jenis" class="block text-sm font-medium text-gray-700">Jenis Aset</label>
                <select name="jenis" id="jenis" class="mt-1 p-2 w-full border border-gray-300 rounded-lg" onchange="toggleFields()" required>
                    <option value="ruangan">Ruangan</option>
                    <option value="laboratorium">Laboratorium</option>
                    <option value="fasilitas">Fasilitas</option>
                </select>
            </div>

            <div id="fakultas-field" class="mb-4 hidden">
                <label for="fakultas" class="block text-sm font-medium text-gray-700">Fakultas</label>
                <select name="fakultas" id="fakultas" class="mt-1 p-2 w-full border border-gray-300 rounded-lg">
                    <option value="Fakultas Adab dan Bahasa">Fakultas Adab dan Bahasa</option>
                    <option value="Fakultas Ekonomi Dan Bisnis Islam">Fakultas Ekonomi Dan Bisnis Islam</option>
                    <option value="Fakultas Ilmu Tarbiyah">Fakultas Ilmu Tarbiyah</option>
                    <option value="Fakultas Ushuluddin dan Dakwah">Fakultas Ushuluddin dan Dakwah</option>
                    <option value="Fakultas Syariah">Fakultas Syariah</option>
                </select>
            </div>

            <div id="jenis_lab-field" class="mb-4 hidden">
                <label for="jenis_lab" class="block text-sm font-medium text-gray-700">Jenis Laboratorium</label>
                <select name="jenis_lab" id="jenis_lab" class="mt-1 p-2 w-full border border-gray-300 rounded-lg">
                    <option value="Laboratorium Microteaching">Laboratorium Microteaching</option>
                    <option value="Laboratorium Bursa Efek">Laboratorium Bursa Efek</option>
                    <option value="Laboratorium Komputer">Laboratorium Komputer</option>
                    <option value="Laboratorium Multimedia">Laboratorium Multimedia</option>
                    <option value="Laboratorium Bahasa">Laboratorium Bahasa</option>
                    <option value="Laboratorium Bimbingan dan Konseling">Laboratorium Bimbingan dan Konseling</option>
                    <option value="Laboratorium Manuskrip Dan Khasanah Nusantara">Laboratorium Manuskrip Dan Khasanah Nusantara</option>
                    <option value="Laboratorium Jurnalistik">Laboratorium Jurnalistik</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="4" class="mt-1 p-2 w-full border border-gray-300 rounded-lg" placeholder="Tulis deskripsi aset di sini..."></textarea>
            </div>

            <div class="mb-4">
                <label for="gambar" class="block text-sm font-medium text-gray-700">Gambar</label>
                <input type="file" name="gambar" id="gambar" accept="image/*" class="mt-1 w-full">
                <img id="preview" src="#" alt="Preview Gambar" class="mt-4 max-h-64 hidden border rounded">
            </div>

            <button type="submit" class="mt-4 bg-green-500 hover:bg-green-700 text-white px-4 py-2 rounded-lg">Simpan</button>
        </form>
    </main>
</div>

<!-- Script -->
<script>
    // Tampilkan/Hide input fakultas dan jenis_lab sesuai pilihan jenis
    function toggleFields() {
        const jenis = document.getElementById('jenis').value;
        const fakultasField = document.getElementById('fakultas-field');
        const jenisLabField = document.getElementById('jenis_lab-field');

        if (jenis === 'ruangan') {
            fakultasField.classList.remove('hidden');
            jenisLabField.classList.add('hidden');
        } else if (jenis === 'laboratorium') {
            jenisLabField.classList.remove('hidden');
            fakultasField.classList.add('hidden');
        } else {
            fakultasField.classList.add('hidden');
            jenisLabField.classList.add('hidden');
        }
    }

    // Preview gambar otomatis
    document.getElementById('gambar').addEventListener('change', function(event) {
        const [file] = this.files;
        const preview = document.getElementById('preview');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            preview.classList.add('hidden');
        }
    });

    // Jalankan fungsi awal saat halaman dimuat
    window.onload = toggleFields;
</script>

</body>
</html>
