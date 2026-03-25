@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-2xl font-semibold text-gray-800 mb-6">Daftar Role</h2>

    <a href="{{ route('superadmin.roles.create') }}" class="bg-green-500 text-white px-4 py-2 rounded-md mb-4 inline-block">Tambah Role</a>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto shadow rounded-lg">
        <table class="min-w-full bg-white">
            <thead>
                <tr class="border-b">
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Nama Role</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Permissions</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($roles as $role)
                    <tr class="border-b">
                        <td class="px-6 py-4">{{ $role->name }}</td>
                        <td class="px-6 py-4">
                            @foreach($role->permissions as $permission)
                                <span class="inline-block bg-gray-200 text-gray-700 px-2 py-1 rounded-full text-xs">{{ $permission->name }}</span>
                            @endforeach
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('superadmin.roles.edit', $role->id) }}" class="text-blue-500">Edit</a> |
                            <form action="{{ route('superadmin.roles.destroy', $role->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus role ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
