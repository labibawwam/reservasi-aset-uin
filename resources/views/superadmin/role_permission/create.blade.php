@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-2xl font-semibold text-gray-800 mb-6">Tambah Role Baru</h2>

    <form action="{{ route('superadmin.roles.store') }}" method="POST" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        @csrf

        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-bold mb-2">Nama Role:</label>
            <input type="text" name="name" id="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Permissions:</label>
            <div class="grid grid-cols-2 gap-2">
                @foreach($permissions as $permission)
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" class="form-checkbox">
                        <span class="ml-2">{{ $permission->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">Simpan</button>
        <a href="{{ route('superadmin.roles.index') }}" class="ml-2 text-gray-600">Kembali</a>
    </form>
</div>
@endsection
