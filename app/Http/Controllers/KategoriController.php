<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $jenis = $request->get('jenis', 'atk');
        $query = Kategori::withCount('barangs')->where('jenis', $jenis)->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('kode_kategori', 'like', "%{$request->search}%")
                  ->orWhere('nama_kategori', 'like', "%{$request->search}%");
            });
        }

        $kategoris = $query->paginate(20)->withQueryString();
        $countAtk = Kategori::where('jenis', 'atk')->count();
        $countMp  = Kategori::where('jenis', 'material_promosi')->count();

        return view('kategori.index', compact('kategoris', 'jenis', 'countAtk', 'countMp'));
    }

    public function lookup(Request $request)
    {
        $kode = $request->query('kode');
        $kategori = Kategori::where('kode_kategori', $kode)->first();

        if (!$kategori) {
            return response()->json(['found' => false]);
        }

        return response()->json([
            'found'          => true,
            'id'             => $kategori->id,
            'kode_kategori'  => $kategori->kode_kategori,
            'nama_kategori'  => $kategori->nama_kategori,
            'deskripsi'      => $kategori->deskripsi,
        ]);
    }

    public function create()
    {
        $kodeList = Kategori::pluck('kode_kategori');
        return view('kategori.create', compact('kodeList'));
    }

    public function store(Request $request)
    {
        if ($request->filled('existing_id')) {
            $kategori = Kategori::findOrFail($request->existing_id);
            return redirect()->route('kategori.edit', $kategori)
                ->with('info', 'Kategori sudah ada. Silakan edit data di sini.');
        }

        $validated = $request->validate([
            'kode_kategori' => 'required|string|max:50|unique:kategoris,kode_kategori',
            'nama_kategori' => 'required|string|max:255',
            'jenis'         => 'required|in:atk,material_promosi',
            'deskripsi'     => 'nullable|string',
        ]);

        Kategori::create($validated);

        return redirect()->route('kategori.index', ['jenis' => $validated['jenis']])
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit(Kategori $kategori)
    {
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $validated = $request->validate([
            'kode_kategori' => 'required|string|max:50|unique:kategoris,kode_kategori,' . $kategori->id,
            'nama_kategori' => 'required|string|max:255',
            'jenis'         => 'required|in:atk,material_promosi',
            'deskripsi'     => 'nullable|string',
        ]);

        $kategori->update($validated);

        return redirect()->route('kategori.index', ['jenis' => $validated['jenis']])
            ->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->barangs()->count() > 0) {
            return redirect()->route('kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki barang');
        }

        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus');
    }
}
