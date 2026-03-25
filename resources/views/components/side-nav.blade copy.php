<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <title>Document</title>
</head>
<body >
     <!-- Sidebar -->
     <aside class="w-64 bg-green-200 p-6 hidden md:block shadow-lg min-h-screen">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-green-900">Superadmin</h2>
            <p class="text-sm text-green-700">Pengelolaan Aset Universitas</p>
        </div>
        <nav class="space-y-4">
            @foreach([
                ['route' => 'superadmin.users.index', 'icon' => 'mdi:account-group', 'label' => 'Manajemen Pengguna'],
                ['route' => 'superadmin.assets.index', 'icon' => 'mdi:tools', 'label' => 'Manajemen Aset'],
                ['route' => 'superadmin.peminjaman.index', 'icon' => 'mdi:file-document', 'label' => 'Manajemen Peminjaman'],
                ['route' => 'superadmin.settings.index', 'icon' => 'mdi:cog', 'label' => 'Pengelolaan Sistem'],
                ['route' => 'superadmin.reports.index', 'icon' => 'mdi:chart-line', 'label' => 'Laporan & Monitoring'],
                ['route' => 'superadmin.audit.index', 'icon' => 'mdi:shield-search', 'label' => 'Keamanan & Audit'],
            ] as $item)
            <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-green-300 transition-all">
                <iconify-icon icon="{{ $item['icon'] }}" width="24"></iconify-icon>
                <span class="text-sm font-medium">{{ $item['label'] }}</span>
            </a>
            @endforeach

            <form method="POST" action="{{ route('logout') }}" class="mt-10">
                @csrf
                <button type="submit" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-green-300 transition-all w-full">
                    <iconify-icon icon="mdi:exit-to-app" width="24"></iconify-icon>
                    <span class="text-sm font-medium">Logout</span>
                </button>
            </form>
        </nav>
    </aside>
</body>
</html>