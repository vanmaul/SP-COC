<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use Illuminate\Http\Request;

class DivisiController extends Controller
{
    public function index()
    {
        $divisis = Divisi::withCount('users')->latest()->paginate(20);
        return view('divisi.index', compact('divisis'));
    }

    public function create()
    {
        return view('divisi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_divisi' => 'required|string|max:50|unique:divisis,kode_divisi',
            'nama_divisi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        Divisi::create($validated);

        return redirect()->route('divisi.index')
            ->with('success', 'Divisi berhasil ditambahkan');
    }

    public function edit(Divisi $divisi)
    {
        return view('divisi.edit', compact('divisi'));
    }

    public function update(Request $request, Divisi $divisi)
    {
        $validated = $request->validate([
            'kode_divisi' => 'required|string|max:50|unique:divisis,kode_divisi,' . $divisi->id,
            'nama_divisi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $divisi->update($validated);

        return redirect()->route('divisi.index')
            ->with('success', 'Divisi berhasil diperbarui');
    }

    public function destroy(Divisi $divisi)
    {
        if ($divisi->users()->count() > 0) {
            return redirect()->route('divisi.index')
                ->with('error', 'Divisi tidak dapat dihapus karena masih memiliki user');
        }

        $divisi->delete();

        return redirect()->route('divisi.index')
            ->with('success', 'Divisi berhasil dihapus');
    }
}
