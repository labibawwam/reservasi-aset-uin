<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Landing Page | RMspace</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
</head>
<body class="bg-gray-50">

<!-- Navbar -->
<nav class="bg-green-600 p-4 shadow-md relative z-50">
    <div class="max-w-7xl mx-auto flex items-center justify-between">
        <!-- Logo -->
        <div class="text-white text-2xl font-bold">
            <a href="{{ route('landing') }}" class="hover:text-gray-300">RMspace</a>
        </div>

        <!-- Hamburger Button (Mobile) -->
        <button id="menuToggle" class="md:hidden text-white focus:outline-none" aria-label="Toggle menu">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>

        <!-- Menu Links -->
        <div id="navLinks"
             class="hidden md:flex md:items-center md:space-x-6 flex-col md:flex-row mt-4 md:mt-0 bg-green-600 md:bg-transparent w-full md:w-auto absolute md:static top-full left-0 px-4 md:px-0 py-4 md:py-0 rounded-b-lg md:rounded-none shadow-md md:shadow-none">
            <a href="{{ route('landing') }}" class="text-white hover:text-yellow-200 py-2 md:py-0 block md:inline">Beranda</a>
            <a href="{{ route('fasilitas.index') }}" class="text-white hover:text-yellow-200 py-2 md:py-0 block md:inline">Fasilitas</a>
            <a href="{{ route('ruangan.index') }}" class="text-white hover:text-yellow-200 py-2 md:py-0 block md:inline">Ruangan</a>
            <a href="{{ route('laboratorium.index') }}" class="text-white hover:text-yellow-200 py-2 md:py-0 block md:inline">Laboratorium</a>

            @if (Route::has('login'))
                @auth
                    <a href="{{ route('peminjaman.index') }}" class="text-white hover:text-yellow-200 py-2 md:py-0 block md:inline">Peminjaman</a>
                    <a href="{{ route('logout') }}" class="text-white hover:text-yellow-200 py-2 md:py-0 block md:inline"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                @else
                    <a href="{{ route('login') }}" class="text-white hover:text-yellow-200 py-2 md:py-0 block md:inline">Login</a>
                @endauth
            @endif
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="bg-green-600 text-white py-24">
    <div class="max-w-5xl mx-auto text-center px-4">
        <h1 class="text-5xl font-extrabold leading-tight">Selamat Datang di <span class="text-yellow-300">RMspace</span></h1>
        <p class="mt-4 text-lg md:text-xl">Sistem peminjaman aset kampus berbasis digital, cepat, dan efisien.</p>
        @auth
            <a href="{{ route('peminjaman.index') }}" class="mt-8 inline-block bg-white text-green-600 font-semibold py-3 px-6 rounded-full shadow hover:bg-gray-100 transition">Lihat Peminjaman</a>
        @else
            <a href="{{ route('login') }}" class="mt-8 inline-block bg-white text-green-600 font-semibold py-3 px-6 rounded-full shadow hover:bg-gray-100 transition">Mulai Sekarang</a>
        @endauth
    </div>
</section>

<!-- Section Fasilitas, Ruangan, Laboratorium -->
<section class="py-16 bg-gray-100">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-12">Eksplorasi Fasilitas Kami</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Card Fasilitas -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition">
                <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=800&q=80" alt="Fasilitas" class="w-full h-48 object-cover rounded-md mb-4">
                <h3 class="text-xl font-semibold text-green-600 mb-2">Fasilitas</h3>
                <p class="text-gray-600">Berbagai fasilitas lengkap tersedia untuk mendukung kegiatan akademik dan non-akademik kampus.</p>
                <button class="lihat-selengkapnya text-green-600 font-semibold hover:underline mt-4" data-jenis="fasilitas">Lihat Selengkapnya &rarr;</button>
            </div>

            <!-- Card Ruangan -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition">
                <img src="https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=800&q=80" alt="Ruangan" class="w-full h-48 object-cover rounded-md mb-4">
                <h3 class="text-xl font-semibold text-green-600 mb-2">Ruangan</h3>
                <p class="text-gray-600">Ruangan kelas dan seminar yang nyaman serta lengkap untuk kegiatan pembelajaran dan diskusi.</p>
                <button class="lihat-selengkapnya text-green-600 font-semibold hover:underline mt-4" data-jenis="ruangan">Lihat Selengkapnya &rarr;</button>
            </div>

            <!-- Card Laboratorium -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition">
                <img src="https://images.unsplash.com/photo-1554475901-4538ddfbccc2?auto=format&fit=crop&w=800&q=80" alt="Laboratorium" class="w-full h-48 object-cover rounded-md mb-4">
                <h3 class="text-xl font-semibold text-green-600 mb-2">Laboratorium</h3>
                <p class="text-gray-600">Laboratorium dengan peralatan modern untuk mendukung riset dan praktikum mahasiswa.</p>
                <button class="lihat-selengkapnya text-green-600 font-semibold hover:underline mt-4" data-jenis="laboratorium">Lihat Selengkapnya &rarr;</button>
            </div>
        </div>
    </div>
</section>

<!-- Section detail assets hasil AJAX -->
<section id="detail-assets" class="max-w-6xl mx-auto px-4 mt-12 hidden">
    <h2 id="detail-title" class="text-3xl font-bold text-gray-800 mb-6"></h2>
    <div id="detail-list" class="grid md:grid-cols-3 gap-8"></div>
    <button id="close-detail" class="mt-8 px-6 py-3 bg-green-600 text-white rounded hover:bg-green-700 transition">Tutup</button>
</section>

<!-- Tentang -->
<section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Kenapa Memilih RMspace?</h2>
        <div class="grid md:grid-cols-3 gap-8 mt-8">
            <div class="bg-gray-50 p-6 rounded-lg shadow hover:shadow-lg transition">
                <h3 class="text-xl font-semibold mb-2 text-green-600">Cepat & Praktis</h3>
                <p class="text-gray-600">Peminjaman ruangan dan laboratorium cukup dari satu platform, tanpa repot.</p>
            </div>
            <div class="bg-gray-50 p-6 rounded-lg shadow hover:shadow-lg transition">
                <h3 class="text-xl font-semibold mb-2 text-green-600">Data Tertata</h3>
                <p class="text-gray-600">Semua data tercatat otomatis dan dapat diakses kapan saja oleh pengguna.</p>
            </div>
            <div class="bg-gray-50 p-6 rounded-lg shadow hover:shadow-lg transition">
                <h3 class="text-xl font-semibold mb-2 text-green-600">Terintegrasi</h3>
                <p class="text-gray-600">Langsung terhubung dengan sistem kampus UIN Surakarta untuk otorisasi yang valid.</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-green-600 text-white py-12 mt-16">
    <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-8">
        <div>
            <h3 class="text-2xl font-bold mb-4">RMspace - UIN Surakarta</h3>
            <p>Platform digital untuk mempermudah peminjaman fasilitas kampus oleh mahasiswa dan civitas akademika.</p>
        </div>
        <div>
            <h4 class="text-xl font-semibold mb-4">Kontak Kami</h4>
            <ul class="text-sm space-y-2">
                <li>Jl. Pandawa, Kartasura, Sukoharjo</li>
                <li>Email: info@uinsurakarta.ac.id</li>
                <li>Telepon: (0271) 123456</li>
            </ul>
        </div>
        <div>
            <h4 class="text-xl font-semibold mb-4">Ikuti Kami</h4>
            <div class="flex space-x-4 text-sm">
                <a href="#" class="hover:text-yellow-200">Facebook</a>
                <a href="#" class="hover:text-yellow-200">Instagram</a>
                <a href="#" class="hover:text-yellow-200">Twitter</a>
            </div>
        </div>
    </div>

    <div class="mt-10 text-center text-sm text-white border-t border-white/20 pt-4">
        &copy; {{ date('Y') }} UIN Surakarta - RMspace. Semua Hak Dilindungi.
    </div>
</footer>

<script>
document.querySelectorAll('.lihat-selengkapnya').forEach(button => {
    button.addEventListener('click', () => {
        const jenis = button.getAttribute('data-jenis');

        fetch(`/assets/${jenis}`)
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById('detail-assets');
                const title = document.getElementById('detail-title');
                const list = document.getElementById('detail-list');

                title.textContent = jenis.charAt(0).toUpperCase() + jenis.slice(1);
                list.innerHTML = '';

                if (data.length === 0) {
                    list.innerHTML = '<p class="col-span-3 text-gray-600">Data tidak ditemukan.</p>';
                } else {
                    data.forEach(item => {
                        const card = document.createElement('div');
                        card.className = 'bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition';

                        const img = document.createElement('img');

                        // Gunakan path langsung dari controller
                        img.src = item.gambar ? item.gambar : 'https://via.placeholder.com/800x400?text=No+Image';

                        img.alt = item.nama || 'Gambar Aset';
                        img.className = 'w-full h-48 object-cover rounded-md mb-4';

                        const h3 = document.createElement('h3');
                        h3.className = 'text-xl font-semibold text-green-600 mb-2';
                        h3.textContent = item.nama || 'Tanpa Nama';

                        const p = document.createElement('p');
                        p.className = 'text-gray-600';
                        p.textContent = item.deskripsi || '-';

                        card.appendChild(img);
                        card.appendChild(h3);
                        card.appendChild(p);

                        list.appendChild(card);
                    });
                }

                container.classList.remove('hidden');
                window.scrollTo({ top: container.offsetTop, behavior: 'smooth' });
            })
            .catch(error => {
                console.error(error);
                alert('Gagal memuat data, coba lagi.');
            });
    });
});

document.getElementById('close-detail').addEventListener('click', () => {
    document.getElementById('detail-assets').classList.add('hidden');
});
</script>

<!-- Script for Hamburger Menu -->
<script>
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');

    menuToggle.addEventListener('click', () => {
        navLinks.classList.toggle('hidden');
    });
</script>
