<!-- resources/views/superadmin/users/delete.blade.php -->
<div class="container">
    <h1>Hapus Pengguna</h1>

    <p>Apakah Anda yakin ingin menghapus pengguna <strong>{{ $user->name }}</strong>?</p>

    <form action="{{ route('superadmin.users.destroy', $user->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Hapus</button>
        <a href="{{ route('superadmin.users.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
