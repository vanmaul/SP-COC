<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Satuan;
use App\Models\StockLog;
use App\Services\StockService;
use Illuminate\Http\Request;

class StokController extends Controller
{
    public function __construct(
        protected StockService $stockService
    ) {}

    public function index(Request $request)
    {
        $jenis = $request->get('jenis', 'atk');
        if (!in_array($jenis, ['atk', 'material_promosi'])) {
            $jenis = 'atk';
        }

        $query = Barang::with(['kategori', 'satuan'])->where('jenis', $jenis);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', "%{$search}%")
                  ->orWhere('nama_barang', 'like', "%{$search}%");
            });
        }

        if ($request->has('low_stock')) {
            $query->whereRaw('stok <= minimal_stok');
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $barangs = $query->where('is_active', true)->orderBy('kode_barang')->paginate(15);
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $satuans = Satuan::orderBy('nama_satuan')->get();

        $countAtk = Barang::where('is_active', true)->where('jenis', 'atk')->count();
        $countMp  = Barang::where('is_active', true)->where('jenis', 'material_promosi')->count();

        return view('stok.index', compact('barangs', 'kategoris', 'satuans', 'jenis', 'countAtk', 'countMp'));
    }

    public function history($barangId)
    {
        $barang = Barang::with(['kategori', 'satuan'])->findOrFail($barangId);
        $logs = StockLog::where('barang_id', $barangId)
            ->with('user')
            ->latest()
            ->paginate(20);

        return view('stok.history', compact('barang', 'logs'));
    }

    public function historyPrint($barangId)
    {
        $barang = Barang::with(['kategori', 'satuan'])->findOrFail($barangId);
        $logs = StockLog::where('barang_id', $barangId)
            ->with('user')
            ->latest()
            ->get();

        return view('stok.history-print', compact('barang', 'logs'));
    }

    public function print(Request $request)
    {
        $jenis = $request->get('jenis', 'atk');
        if (!in_array($jenis, ['atk', 'material_promosi'])) {
            $jenis = 'atk';
        }

        $query = Barang::with(['kategori', 'satuan'])
            ->where('jenis', $jenis)
            ->where('is_active', true);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', "%{$search}%")
                  ->orWhere('nama_barang', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->has('low_stock')) {
            $query->whereRaw('stok <= minimal_stok');
        }

        $barangs = $query->orderBy('kode_barang')->get();
        $filterKategori = $request->filled('kategori_id')
            ? Kategori::find($request->kategori_id)
            : null;

        return view('stok.print', compact('barangs', 'jenis', 'filterKategori'));
    }

    /**
     * Stok Masuk
     */
    public function addStock(Request $request, Barang $barang)
    {
        $request->validate([
            'qty' => 'required|integer|min:1',
            'keterangan' => 'required|string|max:500',
        ]);

        try {
            $this->stockService->addStock(
                $barang,
                $request->qty,
                $request->keterangan
            );

            return back()->with('success', "Berhasil menambah stok {$barang->nama_barang} sebanyak {$request->qty}");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menambah stok: ' . $e->getMessage());
        }
    }

    /**
     * Stok Keluar
     */
    public function reduceStock(Request $request, Barang $barang)
    {
        $request->validate([
            'qty' => 'required|integer|min:1',
            'keterangan' => 'required|string|max:500',
        ]);

        try {
            $this->stockService->reduceStock(
                $barang,
                $request->qty,
                $request->keterangan
            );

            return back()->with('success', "Berhasil mengurangi stok {$barang->nama_barang} sebanyak {$request->qty}");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengurangi stok: ' . $e->getMessage());
        }
    }

    /**
     * Adjustment / Stock Opname
     */
    public function adjustStock(Request $request, Barang $barang)
    {
        $request->validate([
            'new_qty' => 'required|integer|min:0',
            'keterangan' => 'required|string|max:500',
        ]);

        try {
            $this->stockService->adjustStock(
                $barang,
                $request->new_qty,
                $request->keterangan
            );

            return back()->with('success', "Berhasil menyesuaikan stok {$barang->nama_barang} menjadi {$request->new_qty}");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal adjustment stok: ' . $e->getMessage());
        }
    }

    /**
     * Update data barang (nama, min stok, dll)
     */
    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'nama_barang'  => 'required|string|max:255',
            'kategori_id'  => 'required|exists:kategoris,id',
            'satuan_id'    => 'required|exists:satuans,id',
            'minimal_stok' => 'required|integer|min:0',
            'lokasi_gudang'=> 'nullable|string|max:255',
            'deskripsi'    => 'nullable|string|max:1000',
            'jenis'        => 'required|in:atk,material_promosi',
        ]);

        try {
            $barang->update($request->only([
                'nama_barang', 'kategori_id', 'satuan_id',
                'minimal_stok', 'lokasi_gudang', 'deskripsi', 'jenis'
            ]));

            return back()->with('success', "Data barang {$barang->nama_barang} berhasil diperbarui");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * Soft delete / nonaktifkan barang
     */
    public function destroy(Barang $barang)
    {
        try {
            $nama = $barang->nama_barang;
            $barang->update(['is_active' => false]);

            return back()->with('success', "Barang {$nama} berhasil dinonaktifkan");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menonaktifkan barang: ' . $e->getMessage());
        }
    }

    /**
     * Input barang secara massal (bulk)
     */
    public function bulkInput(Request $request)
    {
        $request->validate([
            'items'                 => 'required|array|min:1',
            'items.*.nama_barang'   => 'required|string|max:255',
            'items.*.kategori_id'   => 'nullable|integer',
            'items.*.kategori_baru' => 'nullable|string|max:255',
            'items.*.satuan_id'     => 'nullable|integer',
            'items.*.satuan_baru'   => 'nullable|string|max:100',
            'items.*.stok'          => 'required|integer|min:0',
            'items.*.minimal_stok'  => 'nullable|integer|min:0',
            'items.*.lokasi_gudang' => 'nullable|string|max:255',
            'items.*.deskripsi'     => 'nullable|string|max:1000',
            'items.*.jenis'         => 'nullable|in:atk,material_promosi',
        ]);

        $saved = 0;
        $errors = [];

        foreach ($request->items as $idx => $item) {
            try {
                // Resolve or create Kategori
                $kategoriId = null;
                if (!empty($item['kategori_baru'])) {
                    $kat = Kategori::firstOrCreate(
                        ['nama_kategori' => trim($item['kategori_baru'])],
                        ['kode_kategori' => 'KAT-' . strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $item['kategori_baru']), 0, 6)) . '-' . rand(100,999), 'is_active' => true]
                    );
                    $kategoriId = $kat->id;
                } elseif (!empty($item['kategori_id'])) {
                    $kategoriId = $item['kategori_id'];
                }

                // Resolve or create Satuan
                $satuanId = null;
                if (!empty($item['satuan_baru'])) {
                    $sat = Satuan::firstOrCreate(
                        ['nama_satuan' => trim($item['satuan_baru'])],
                        ['kode_satuan' => strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $item['satuan_baru']), 0, 6))]
                    );
                    $satuanId = $sat->id;
                } elseif (!empty($item['satuan_id'])) {
                    $satuanId = $item['satuan_id'];
                }

                // Generate kode_barang
                $lastKode = Barang::withTrashed()->orderByDesc('id')->value('kode_barang');
                $nextNum = 1;
                if ($lastKode && preg_match('/(\d+)$/', $lastKode, $m)) {
                    $nextNum = ((int)$m[1]) + 1;
                }
                $kodeBarang = 'BRG-' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
                // Ensure uniqueness
                while (Barang::withTrashed()->where('kode_barang', $kodeBarang)->exists()) {
                    $nextNum++;
                    $kodeBarang = 'BRG-' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
                }

                $barang = Barang::create([
                    'kode_barang'   => $kodeBarang,
                    'nama_barang'   => trim($item['nama_barang']),
                    'kategori_id'   => $kategoriId,
                    'satuan_id'     => $satuanId,
                    'stok'          => 0,
                    'minimal_stok'  => isset($item['minimal_stok']) ? (int)$item['minimal_stok'] : 0,
                    'lokasi_gudang' => $item['lokasi_gudang'] ?? null,
                    'deskripsi'     => $item['deskripsi'] ?? null,
                    'jenis'         => $item['jenis'] ?? 'atk',
                    'is_active'     => true,
                ]);

                // Log stok awal
                if ((int)$item['stok'] > 0) {
                    $this->stockService->addStock($barang, (int)$item['stok'], 'Stok awal (input massal)');
                }

                $saved++;
            } catch (\Exception $e) {
                $errors[] = "Baris " . ($idx + 1) . " ({$item['nama_barang']}): " . $e->getMessage();
            }
        }

        if ($saved > 0 && empty($errors)) {
            return back()->with('success', "Berhasil menyimpan {$saved} barang baru.");
        } elseif ($saved > 0) {
            return back()->with('success', "Berhasil menyimpan {$saved} barang. Beberapa baris gagal: " . implode('; ', $errors));
        } else {
            return back()->with('error', 'Gagal menyimpan: ' . implode('; ', $errors));
        }
    }
}
