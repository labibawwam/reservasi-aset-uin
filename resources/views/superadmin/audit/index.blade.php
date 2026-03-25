<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-3xl text-gray-200 leading-tight">
            {{ __('Keamanan & Audit') }}
        </h2>
    </x-slot>

    <div class="flex h-screen bg-gradient-to-r from-gray-800 to-gray-900">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-800 text-white p-6 space-y-6 hidden md:block transition-all duration-300" id="sidebar">
            <div class="text-center mb-8">
                <h3 class="text-2xl font-semibold text-gray-200">Superadmin</h3>
                <p class="text-sm text-gray-400">Pengelolaan Sistem Pemindahan Aset</p>
            </div>

            <div class="flex flex-col space-y-4">
                <a href="{{ route('superadmin.users.index') }}" class="flex items-center space-x-4 hover:bg-gray-700 p-3 rounded-lg transition-all duration-300">
                    <span class="iconify" data-icon="mdi:account-group" style="font-size: 28px;"></span>
                    <span class="text-lg">Manajemen Pengguna</span>
                </a>
                <a href="{{ route('superadmin.assets.index') }}" class="flex items-center space-x-4 hover:bg-gray-700 p-3 rounded-lg transition-all duration-300">
                    <span class="iconify" data-icon="mdi:tools" style="font-size: 28px;"></span>
                    <span class="text-lg">Manajemen Aset</span>
                </a>
                <a href="{{ route('superadmin.peminjaman.index') }}" class="flex items-center space-x-4 hover:bg-gray-700 p-3 rounded-lg transition-all duration-300">
                    <span class="iconify" data-icon="mdi:file-document" style="font-size: 28px;"></span>
                    <span class="text-lg">Manajemen Peminjaman</span>
                </a>
                <a href="{{ route('superadmin.settings.index') }}" class="flex items-center space-x-4 hover:bg-gray-700 p-3 rounded-lg transition-all duration-300">
                    <span class="iconify" data-icon="mdi:cog" style="font-size: 28px;"></span>
                    <span class="text-lg">Pengelolaan Sistem</span>
                </a>
                <a href="{{ route('superadmin.reports.index') }}" class="flex items-center space-x-4 hover:bg-gray-700 p-3 rounded-lg transition-all duration-300">
                    <span class="iconify" data-icon="mdi:chart-line" style="font-size: 28px;"></span>
                    <span class="text-lg">Laporan & Monitoring</span>
                </a>
                <a href="{{ route('superadmin.audit.index') }}" class="flex items-center space-x-4 bg-gray-700 p-3 rounded-lg transition-all duration-300">
                    <span class="iconify" data-icon="mdi:shield-search" style="font-size: 28px;"></span>
                    <span class="text-lg">Keamanan & Audit</span>
                </a>

                <!-- Logout Button -->
                <form method="POST" action="{{ route('logout') }}" class="mt-8">
                    @csrf
                    <button type="submit" class="flex items-center space-x-4 hover:bg-gray-700 p-3 rounded-lg transition-all duration-300">
                        <span class="iconify" data-icon="mdi:exit-to-app" style="font-size: 28px;"></span>
                        <span class="text-lg">Logout</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 bg-gray-100 p-8 overflow-y-auto">
            <!-- Audit Log Table -->
            <div class="max-w-screen-xl mx-auto">
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <h3 class="text-xl font-semibold text-gray-800 mb-6">Log Aktivitas Pengguna</h3>
                    
                    <!-- Search Bar -->
                    <div class="mb-4">
                        <input type="text" class="w-full p-3 rounded-lg border border-gray-300" placeholder="Cari log aktivitas...">
                    </div>

                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full table-auto text-left text-sm text-gray-500">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-2 text-gray-800">ID Aktivitas</th>
                                    <th class="px-4 py-2 text-gray-800">Pengguna</th>
                                    <th class="px-4 py-2 text-gray-800">Tindakan</th>
                                    <th class="px-4 py-2 text-gray-800">Waktu</th>
                                    <th class="px-4 py-2 text-gray-800">IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($auditLogs as $log)
                                    <tr>
                                        <td class="px-4 py-2">{{ $log->id }}</td>
                                        <td class="px-4 py-2">{{ $log->user->name }}</td>
                                        <td class="px-4 py-2">{{ $log->action }}</td>
                                        <td class="px-4 py-2">{{ $log->created_at->format('d-m-Y H:i') }}</td>
                                        <td class="px-4 py-2">{{ $log->ip_address }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $auditLogs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
