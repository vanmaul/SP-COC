<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\SuratPermintaan;
use App\Models\SuratJalan;
use App\Models\SuratPembelian;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Global search across multiple modules.
     */
    public function globalSearch(Request $request)
    {
        $query = $request->input('q');
        $module = $request->input('module');
        
        if (empty($query)) {
            return redirect()->back()->with('info', 'Please enter a search term');
        }
        
        $results = [];
        
        // Search based on module or search all if no module specified
        if (empty($module) || $module === 'surat_permintaan') {
            $results['surat_permintaan'] = $this->searchSuratPermintaan($query);
        }
        
        if (empty($module) || $module === 'surat_jalan') {
            $results['surat_jalan'] = $this->searchSuratJalan($query);
        }
        
        if (empty($module) || $module === 'surat_pembelian') {
            $results['surat_pembelian'] = $this->searchSuratPembelian($query);
        }
        
        if (empty($module) || $module === 'barang') {
            $results['barang'] = $this->searchBarang($query);
        }
        
        if (empty($module) || $module === 'users') {
            $results['users'] = $this->searchUsers($query);
        }
        
        return view('search.results', compact('results', 'query', 'module'));
    }
    
    private function searchSuratPermintaan($query)
    {
        return SuratPermintaan::where('nomor_sp', 'like', "%{$query}%")
            ->orWhere('keperluan', 'like', "%{$query}%")
            ->orWhere('catatan', 'like', "%{$query}%")
            ->orWhereHas('cabang', function($q) use ($query) {
                $q->where('nama', 'like', "%{$query}%");
            })
            ->with(['cabang', 'user'])
            ->latest()
            ->limit(10)
            ->get();
    }
    
    private function searchSuratJalan($query)
    {
        return SuratJalan::where('nomor_sj', 'like', "%{$query}%")
            ->orWhere('pengirim', 'like', "%{$query}%")
            ->orWhere('penerima', 'like', "%{$query}%")
            ->orWhere('alamat_tujuan', 'like', "%{$query}%")
            ->with(['suratPermintaan', 'cabang'])
            ->latest()
            ->limit(10)
            ->get();
    }
    
    private function searchSuratPembelian($query)
    {
        return SuratPembelian::where('nomor_po', 'like', "%{$query}%")
            ->orWhere('supplier', 'like', "%{$query}%")
            ->orWhere('catatan', 'like', "%{$query}%")
            ->with('user')
            ->latest()
            ->limit(10)
            ->get();
    }
    
    private function searchBarang($query)
    {
        return Barang::where('kode', 'like', "%{$query}%")
            ->orWhere('nama', 'like', "%{$query}%")
            ->orWhere('deskripsi', 'like', "%{$query}%")
            ->orWhereHas('kategori', function($q) use ($query) {
                $q->where('nama', 'like', "%{$query}%");
            })
            ->with(['kategori', 'satuan'])
            ->latest()
            ->limit(10)
            ->get();
    }
    
    private function searchUsers($query)
    {
        return User::where('name', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->orWhere('phone', 'like', "%{$query}%")
            ->with(['roles', 'cabang'])
            ->latest()
            ->limit(10)
            ->get();
    }
}
