<?php
namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Asset;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['user', 'asset'])->get();
        return view('superadmin.peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $users = User::where('role', 'mahasiswa')->get(); // Menampilkan mahasiswa
        $assets = Asset::all(); // Menampilkan semua aset
        return view('superadmin.peminjaman.create', compact('users', 'assets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'asset_id' => 'required|exists:assets,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'status' => 'required|in:pending,disetujui,ditolak,selesai',
            'catatan' => 'nullable|string',
        ]);

        // Cek duplikasi peminjaman aset dalam waktu tumpang tindih hanya untuk yang sudah disetujui
        $isOverlap = Peminjaman::where('asset_id', $request->asset_id)
            ->where('status', 'disetujui')
            ->where(function ($query) use ($request) {
                $query->whereBetween('tanggal_pinjam', [$request->tanggal_pinjam, $request->tanggal_kembali])
                    ->orWhereBetween('tanggal_kembali', [$request->tanggal_pinjam, $request->tanggal_kembali])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('tanggal_pinjam', '<=', $request->tanggal_pinjam)
                          ->where('tanggal_kembali', '>=', $request->tanggal_kembali);
                    });
            })
            ->exists();

        if ($isOverlap) {
            return back()->withErrors(['asset_id' => 'Aset ini sudah dipinjam pada rentang tanggal tersebut dan sudah disetujui.'])->withInput();
        }

        Peminjaman::create([
            'user_id' => $request->user_id,
            'asset_id' => $request->asset_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => $request->status,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('superadmin.peminjaman.index')->with('success', 'Peminjaman berhasil dibuat!');
    }

    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $users = User::where('role', 'mahasiswa')->get();
        $assets = Asset::all();
        return view('superadmin.peminjaman.edit', compact('peminjaman', 'users', 'assets'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'asset_id' => 'required|exists:assets,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'status' => 'required|in:pending,disetujui,ditolak,selesai',
            'catatan' => 'nullable|string',
        ]);

        // Cek duplikasi peminjaman aset dalam waktu tumpang tindih hanya yang sudah disetujui, kecuali yang sedang diedit
        $isOverlap = Peminjaman::where('id', '!=', $id)
            ->where('asset_id', $request->asset_id)
            ->where('status', 'disetujui')
            ->where(function ($query) use ($request) {
                $query->whereBetween('tanggal_pinjam', [$request->tanggal_pinjam, $request->tanggal_kembali])
                    ->orWhereBetween('tanggal_kembali', [$request->tanggal_pinjam, $request->tanggal_kembali])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('tanggal_pinjam', '<=', $request->tanggal_pinjam)
                          ->where('tanggal_kembali', '>=', $request->tanggal_kembali);
                    });
            })
            ->exists();

        if ($isOverlap) {
            return back()->withErrors(['asset_id' => 'Aset ini sudah dipinjam pada rentang tanggal tersebut dan sudah disetujui.'])->withInput();
        }

        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update([
            'user_id' => $request->user_id,
            'asset_id' => $request->asset_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => $request->status,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('superadmin.peminjaman.index')->with('success', 'Peminjaman berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();

        return redirect()->route('superadmin.peminjaman.index')->with('success', 'Peminjaman berhasil dihapus!');
    }

    public function show($id)
    {
        $peminjaman = Peminjaman::with(['user', 'asset'])->findOrFail($id);
        return view('superadmin.peminjaman.show', compact('peminjaman'));
    }
}
