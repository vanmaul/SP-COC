<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Satuan;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $jenis = $request->get('jenis', 'atk');
        $query = Barang::with(['kategori', 'satuan'])->where('jenis', $jenis);

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('kode_barang', 'like', "%{$request->search}%")
                  ->orWhere('nama_barang', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $barangs   = $query->paginate(15)->withQueryString();
        $kategoris = Kategori::where('is_active', true)->where('jenis', $jenis)->get();
        $countAtk  = Barang::where('jenis', 'atk')->count();
        $countMp   = Barang::where('jenis', 'material_promosi')->count();

        return view('barang.index', compact('barangs', 'kategoris', 'jenis', 'countAtk', 'countMp'));
    }

    public function show(Barang $barang)
    {
        $barang->load(['kategori', 'satuan', 'stockLogs']);
        $recentLogs = $barang->stockLogs()->latest()->take(10)->get();
        $totalPermintaan = $barang->suratPermintaanDetails()->sum('quantity');
        $totalPengiriman = $barang->suratJalanDetails()->sum('quantity');
        
        return view('barang.show', compact('barang', 'recentLogs', 'totalPermintaan', 'totalPengiriman'));
    }

    public function lookup(Request $request)
    {
        $kode = $request->query('kode');
        $barang = Barang::with(['kategori', 'satuan'])
            ->where('kode_barang', $kode)
            ->first();

        if (!$barang) {
            return response()->json(['found' => false]);
        }

        return response()->json([
            'found'         => true,
            'id'            => $barang->id,
            'kode_barang'   => $barang->kode_barang,
            'nama_barang'   => $barang->nama_barang,
            'kategori_id'   => $barang->kategori_id,
            'satuan_id'     => $barang->satuan_id,
            'stok'          => $barang->stok,
            'minimal_stok'  => $barang->minimal_stok,
            'lokasi_gudang' => $barang->lokasi_gudang,
            'merk'          => $barang->merk,
            'deskripsi'     => $barang->deskripsi,
        ]);
    }

    public function create()
    {
        $kategoris = Kategori::where('is_active', true)->get();
        $satuans = Satuan::all();
        $kodeList = Barang::pluck('kode_barang');
        
        return view('barang.create', compact('kategoris', 'satuans', 'kodeList'));
    }

    public function store(Request $request)
    {
        // Jika kode sudah ada, arahkan ke halaman edit
        if ($request->filled('existing_id')) {
            $barang = Barang::findOrFail($request->existing_id);
            return redirect()->route('barang.edit', $barang)
                ->with('info', 'Barang sudah ada. Silakan edit data di sini.');
        }

        $validated = $request->validate([
            'kode_barang'   => 'required|unique:barangs,kode_barang',
            'nama_barang'   => 'required',
            'jenis'         => 'required|in:atk,material_promosi',
            'kategori_id'   => 'required|exists:kategoris,id',
            'satuan_id'     => 'required|exists:satuans,id',
            'merk'          => 'nullable|string|max:255',
            'lokasi_gudang' => 'nullable|string|max:255',
            'stok'          => 'nullable|numeric|min:0',
            'minimal_stok'  => 'nullable|numeric|min:0',
            'deskripsi'     => 'nullable|string',
        ]);

        Barang::create($validated);

        return redirect()->route('barang.index', ['jenis' => $validated['jenis']])
            ->with('success', 'Barang berhasil ditambahkan');
    }

    public function edit(Barang $barang)
    {
        $kategoris = Kategori::where('is_active', true)->get();
        $satuans = Satuan::all();

        return view('barang.edit', compact('barang', 'kategoris', 'satuans'));
    }

    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'kode_barang'   => 'required|unique:barangs,kode_barang,' . $barang->id,
            'nama_barang'   => 'required',
            'jenis'         => 'required|in:atk,material_promosi',
            'kategori_id'   => 'required|exists:kategoris,id',
            'satuan_id'     => 'required|exists:satuans,id',
            'merk'          => 'nullable|string|max:255',
            'lokasi_gudang' => 'nullable|string|max:255',
            'minimal_stok'  => 'nullable|numeric|min:0',
            'deskripsi'     => 'nullable|string',
        ]);

        $barang->update($validated);

        return redirect()->route('barang.index', ['jenis' => $validated['jenis']])
            ->with('success', 'Barang berhasil diperbarui');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();
        
        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil dihapus');
    }

    public function print(Request $request)
    {
        $jenis = $request->get('jenis', 'atk');
        $query = Barang::with(['kategori', 'satuan'])->where('jenis', $jenis);

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('kode_barang', 'like', "%{$request->search}%")
                  ->orWhere('nama_barang', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $barangs  = $query->orderBy('kode_barang')->get();
        $kategoris = Kategori::where('is_active', true)->where('jenis', $jenis)->get();
        $filterKategori = $request->filled('kategori_id')
            ? Kategori::find($request->kategori_id)
            : null;

        return view('barang.print', compact('barangs', 'jenis', 'filterKategori'));
    }
}
