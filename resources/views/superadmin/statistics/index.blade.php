<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard Statistik</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-green-50 min-h-screen">

<div class="flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-green-100 border-r shadow-md fixed top-0 left-0 h-full hidden md:block">
        <x-side-nav />
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 ml-64 p-6">
        <h1 class="text-3xl font-extrabold text-green-800 mb-6">Dashboard Statistik</h1>

        <!-- Ringkasan -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-6 rounded-lg shadow text-center">
                <h2 class="text-xl font-semibold text-gray-700 mb-2">Total Pengguna</h2>
                <p class="text-4xl font-bold text-green-600">{{ $totalUsers }}</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow text-center">
                <h2 class="text-xl font-semibold text-gray-700 mb-2">Total Aset</h2>
                <p class="text-4xl font-bold text-green-600">{{ $totalAssets }}</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow text-center">
                <h2 class="text-xl font-semibold text-gray-700 mb-2">Total Peminjaman</h2>
                <p class="text-4xl font-bold text-green-600">{{ $totalLoans }}</p>
            </div>
        </div>

        <!-- Charts -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Peminjaman per Status -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold mb-4 text-gray-700">Peminjaman per Status</h2>
                <canvas id="statusChart" class="w-full h-64"></canvas>
            </div>

            <!-- Aset per Jenis -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold mb-4 text-gray-700">Aset per Jenis</h2>
                <canvas id="jenisChart" class="w-full h-64"></canvas>
            </div>

            <!-- Aset per Fakultas -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold mb-4 text-gray-700">Aset per Fakultas</h2>
                <canvas id="fakultasChart" class="w-full h-64"></canvas>
            </div>

            <!-- Peminjaman per Bulan -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold mb-4 text-gray-700">Peminjaman per Bulan ({{ date('Y') }})</h2>
                <canvas id="bulanChart" class="w-full h-64"></canvas>
            </div>
        </div>

        <!-- Top Users -->
        <div class="bg-white p-6 rounded-lg shadow mt-10">
            <h2 class="text-xl font-semibold mb-4 text-gray-700">Top 5 Pengguna dengan Peminjaman Terbanyak</h2>
            <table class="min-w-full table-auto border-collapse border border-gray-200">
                <thead>
                    <tr class="bg-green-100 text-left">
                        <th class="border border-gray-300 px-4 py-2">Nama</th>
                        <th class="border border-gray-300 px-4 py-2">Jumlah Peminjaman</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($topUsers as $item)
                    <tr class="hover:bg-green-50">
                        <td class="border border-gray-300 px-4 py-2">{{ $item->user->name ?? 'N/A' }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $item->total_peminjaman }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </main>
</div>

<script>
    // Data for Status Chart
    const statusLabels = {!! json_encode($loansPerStatus->keys()) !!};
    const statusData = {!! json_encode($loansPerStatus->values()) !!};

    // Data for Jenis Chart
    const jenisLabels = {!! json_encode($assetsPerJenis->keys()) !!};
    const jenisData = {!! json_encode($assetsPerJenis->values()) !!};

    // Data for Fakultas Chart
    const fakultasLabels = {!! json_encode($assetsPerFakultas->keys()) !!};
    const fakultasData = {!! json_encode($assetsPerFakultas->values()) !!};

    // Data for Bulan Chart (January to December)
    const monthLabels = [
        'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
    ];
    const loansPerMonthRaw = {!! json_encode($loansPerMonth) !!};
    // Buat array 12 bulan dengan default 0
    const loansPerMonth = Array(12).fill(0);
    Object.entries(loansPerMonthRaw).forEach(([month, total]) => {
        loansPerMonth[month - 1] = total;  // bulan 1-based index
    });

    // Fungsi buat chart
    function createBarChart(ctx, labels, data, label, bgColor) {
        return new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: label,
                    data: data,
                    backgroundColor: bgColor,
                    borderRadius: 5,
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true, precision:0 },
                },
                plugins: {
                    legend: { display: false },
                }
            }
        });
    }

    // Status Chart
    const ctxStatus = document.getElementById('statusChart').getContext('2d');
    createBarChart(ctxStatus, statusLabels, statusData, 'Jumlah Peminjaman per Status', 'rgba(34,197,94,0.7)');

    // Jenis Chart
    const ctxJenis = document.getElementById('jenisChart').getContext('2d');
    createBarChart(ctxJenis, jenisLabels, jenisData, 'Jumlah Aset per Jenis', 'rgba(5,150,105,0.7)');

    // Fakultas Chart
    const ctxFakultas = document.getElementById('fakultasChart').getContext('2d');
    createBarChart(ctxFakultas, fakultasLabels, fakultasData, 'Jumlah Aset per Fakultas', 'rgba(22,163,74,0.7)');

    // Peminjaman per Bulan Chart
    const ctxBulan = document.getElementById('bulanChart').getContext('2d');
    createBarChart(ctxBulan, monthLabels, loansPerMonth, 'Peminjaman per Bulan', 'rgba(21,128,61,0.7)');
</script>

</body>
</html>
