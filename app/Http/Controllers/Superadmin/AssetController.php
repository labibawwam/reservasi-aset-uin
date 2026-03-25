<?php

namespace App\Http\Controllers\Superadmin;

use App\Models\Asset;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class AssetController extends Controller
{
    public function getByJenis($jenis)
    {
        $assets = Asset::where('jenis', $jenis)->get()->map(function ($asset) {
            return [
                'nama' => $asset->nama,
                'deskripsi' => $asset->deskripsi,
                'gambar' => $asset->gambar ? Storage::url($asset->gambar) : null,
            ];
        });

        return response()->json($assets);
    }

    public function index(Request $request)
    {
        $query = Asset::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('kode', 'like', "%{$search}%")
                    ->orWhere('jenis', 'like', "%{$search}%")
                    ->orWhere('fakultas', 'like', "%{$search}%")
                    ->orWhere('jenis_lab', 'like', "%{$search}%");
            });
        }

        $allowedSorts = ['nama', 'kode', 'jenis', 'fakultas', 'jenis_lab'];
        $sort = $request->get('sort', 'id');
        $direction = $request->get('direction', 'asc');

        if (!in_array($sort, $allowedSorts)) {
            $sort = 'id';
        }

        if (!in_array($direction, ['asc', 'desc'])) {
            $direction = 'asc';
        }

        $assets = $query->orderBy($sort, $direction)->get();

        return view('superadmin.assets.index', compact('assets', 'sort', 'direction'));
    }

    public function create()
    {
        return view('superadmin.assets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'jenis' => 'required|in:fasilitas,ruangan,laboratorium',
            'fakultas' => 'nullable|required_if:jenis,ruangan|string',
            'jenis_lab' => 'nullable|required_if:jenis,laboratorium|string',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|max:2048',
        ]);

        $jenis = $request->input('jenis');
        $jenis_code = match ($jenis) {
            'ruangan' => 'RU',
            'laboratorium' => 'LAB',
            'fasilitas' => 'FS',
            default => ''
        };

        $last_asset = Asset::where('kode', 'like', "$jenis_code-%")
            ->orderBy('kode', 'desc')
            ->first();

        $last_order = $last_asset ? (int)substr($last_asset->kode, -3) : 0;
        $new_order = str_pad($last_order + 1, 3, '0', STR_PAD_LEFT);
        $kode = "$jenis_code-$new_order";

        $asset = new Asset();
        $asset->kode = $kode;
        $asset->nama = $request->input('nama');
        $asset->jenis = $jenis;
        $asset->fakultas = $jenis === 'ruangan' ? $request->input('fakultas') : null;
        $asset->jenis_lab = $jenis === 'laboratorium' ? $request->input('jenis_lab') : null;
        $asset->deskripsi = $request->input('deskripsi');

        if ($request->hasFile('gambar')) {
            $filename = time() . '_' . $request->file('gambar')->getClientOriginalName();
            $path = $request->file('gambar')->storeAs('public/assets', $filename);
            $asset->gambar = 'assets/' . $filename; // disimpan tanpa 'public/'
        }

        $asset->save();

        return redirect()->route('superadmin.assets.index')->with('success', 'Aset berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $asset = Asset::findOrFail($id);
        return view('superadmin.assets.edit', compact('asset'));
    }

    public function update(Request $request, $id)
    {
        $asset = Asset::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'kode' => 'required|unique:assets,kode,' . $asset->id,
            'jenis' => 'required|in:fasilitas,ruangan,laboratorium',
            'fakultas' => 'nullable|required_if:jenis,ruangan|string',
            'jenis_lab' => 'nullable|required_if:jenis,laboratorium|string',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|max:2048',
        ]);

        $asset->nama = $request->input('nama');
        $asset->kode = $request->input('kode');
        $asset->jenis = $request->input('jenis');
        $asset->fakultas = $request->input('jenis') === 'ruangan' ? $request->input('fakultas') : null;
        $asset->jenis_lab = $request->input('jenis') === 'laboratorium' ? $request->input('jenis_lab') : null;
        $asset->deskripsi = $request->input('deskripsi');

        if ($request->hasFile('gambar')) {
            if ($asset->gambar && Storage::exists('public/' . $asset->gambar)) {
                Storage::delete('public/' . $asset->gambar);
            }

            $filename = time() . '_' . $request->file('gambar')->getClientOriginalName();
            $request->file('gambar')->storeAs('public/assets', $filename);
            $asset->gambar = 'assets/' . $filename;
        }

        $asset->save();

        return redirect()->route('superadmin.assets.index')->with('success', 'Aset berhasil diperbarui');
    }

    public function destroy($id)
    {
        $asset = Asset::findOrFail($id);

        if ($asset->gambar && Storage::exists('public/' . $asset->gambar)) {
            Storage::delete('public/' . $asset->gambar);
        }

        $asset->delete();
        return redirect()->route('superadmin.assets.index')->with('success', 'Aset berhasil dihapus');
    }

    public function show($id)
    {
        $asset = Asset::findOrFail($id);
        return view('superadmin.assets.show', compact('asset'));
    }
}
