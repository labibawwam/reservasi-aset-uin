<!-- resources/views/superadmin/users/search.blade.php -->
<div class="container">
    <h1 class="mb-4">Pencarian Pengguna</h1>

    <!-- Form Pencarian Pengguna -->
    <form action="{{ route('superadmin.users.search') }}" method="GET" class="mb-4">
        <input type="text" name="search" placeholder="Cari pengguna..." class="form-control" required>
        <button type="submit" class="btn btn-primary mt-2">Cari</button>
    </form>

    <!-- Hasil Pencarian Pengguna -->
    @if($users->count() > 0)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <a href="{{ route('superadmin.users.show', $user->id) }}" class="btn btn-info">Lihat</a>
                            <a href="{{ route('superadmin.users.edit', $user->id) }}" class="btn btn-warning">Edit</a>

                            <!-- Form untuk Menghapus Pengguna -->
                            <form action="{{ route('superadmin.users.destroy', $user->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
        {{ $users->links() }}
    @else
        <p class="alert alert-warning">Tidak ada pengguna yang ditemukan.</p>
    @endif
</div>
