<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use Illuminate\Http\Request;

class CabangController extends Controller
{
    public function index()
    {
        $cabangs = Cabang::paginate(15);
        return view('cabang.index', compact('cabangs'));
    }

    public function show(Cabang $cabang)
    {
        $cabang->load(['users.roles', 'users.divisi']);
        $totalSuratPermintaan = \App\Models\SuratPermintaan::whereHas('user', function($q) use ($cabang) {
            $q->where('cabang_id', $cabang->id);
        })->count();
        
        return view('cabang.show', compact('cabang', 'totalSuratPermintaan'));
    }

    public function create()
    {
        return view('cabang.create');
    }

    public function map()
    {
        $cabangs = Cabang::orderBy('nama_cabang')
            ->get([
                'id',
                'kode_cabang',
                'nama_cabang',
                'alamat',
                'kota',
                'provinsi',
                'telepon',
                'latitude',
                'longitude',
                'is_active',
            ]);

        $mapboxToken = config('ocms.mapbox.public_token');
        $defaultCenter = config('ocms.mapbox.default_center', [-2.5, 118]);
        $defaultZoom = config('ocms.mapbox.default_zoom', 4.2);

        return view('cabang.map', compact('cabangs', 'mapboxToken', 'defaultCenter', 'defaultZoom'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_cabang' => 'required|unique:cabangs,kode_cabang',
            'nama_cabang' => 'required',
            'alamat' => 'nullable',
            'telepon' => 'nullable',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        Cabang::create($validated);

        return redirect()->route('cabang.index')
            ->with('success', 'Cabang berhasil ditambahkan');
    }

    public function edit(Cabang $cabang)
    {
        return view('cabang.edit', compact('cabang'));
    }

    public function update(Request $request, Cabang $cabang)
    {
        $validated = $request->validate([
            'kode_cabang' => 'required|unique:cabangs,kode_cabang,' . $cabang->id,
            'nama_cabang' => 'required',
            'alamat' => 'nullable',
            'telepon' => 'nullable',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $cabang->update($validated);

        return redirect()->route('cabang.index')
            ->with('success', 'Cabang berhasil diperbarui');
    }

    public function destroy(Cabang $cabang)
    {
        $cabang->delete();
        
        return redirect()->route('cabang.index')
            ->with('success', 'Cabang berhasil dihapus');
    }
}
