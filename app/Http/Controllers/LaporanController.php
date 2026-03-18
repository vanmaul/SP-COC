<?php

namespace App\Http\Controllers;

use App\Models\SuratPermintaan;
use App\Models\Barang;
use App\Models\Cabang;
use App\Exports\KartuStokExport;
use App\Exports\SuratPermintaanExport;
use App\Exports\SuratPermintaanBulananExport;
use App\Exports\StokBarangExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use PDF;

class LaporanController extends Controller
{
    public function suratPermintaan(Request $request)
    {
        $query = SuratPermintaan::with(['cabang', 'user']);

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('tanggal', '<=', $request->end_date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('cabang_id')) {
            $query->where('cabang_id', $request->cabang_id);
        }

        $suratPermintaans = $query->latest()->paginate(20);
        $cabangs = Cabang::where('is_active', true)->get();

        return view('laporan.surat-permintaan', compact('suratPermintaans', 'cabangs'));
    }

    public function kartuStok(Request $request)
    {
        $query = $this->buildKartuStokQuery($request);

        $barangs = $query->orderBy('jenis')->orderBy('nama_barang')->paginate(20)->withQueryString();

        return view('laporan.kartu-stok', compact('barangs'));
    }

    public function printKartuStok(Request $request)
    {
        $query = $this->buildKartuStokQuery($request);

        $barangs = $query->orderBy('jenis')->orderBy('nama_barang')->get();

        return view('laporan.kartu-stok-print', compact('barangs'));
    }

    public function exportKartuStok(Request $request)
    {
        $filters = $request->only(['jenis', 'stock_status', 'search']);

        return Excel::download(
            new KartuStokExport($filters),
            'laporan-kartu-stok-' . date('YmdHis') . '.xlsx'
        );
    }

    public function pdfKartuStok(Request $request)
    {
        $barangs = $this->buildKartuStokQuery($request)
            ->orderBy('jenis')
            ->orderBy('nama_barang')
            ->get();

        $pdf = PDF::loadView('laporan.kartu-stok-pdf', compact('barangs'));

        return $pdf->download('laporan-kartu-stok-' . date('YmdHis') . '.pdf');
    }

    public function suratPermintaanBulanan(Request $request)
    {
        $month = $this->normalizeMonth($request->get('month', now()->format('Y-m')));
        $query = $this->buildSuratPermintaanBulananQuery($request, $month);

        $suratPermintaans = $query->latest()->paginate(20)->withQueryString();

        $summary = [
            'total' => $suratPermintaans->total(),
            'diajukan' => (clone $query)->where('status', 'diajukan')->count(),
            'disetujui' => (clone $query)->whereIn('status', ['disetujui', 'disetujui_kepala_cabang', 'disetujui_ra', 'disetujui_manager', 'selesai'])->count(),
            'ditolak' => (clone $query)->where('status', 'ditolak')->count(),
        ];

        $cabangs = Cabang::where('is_active', true)->orderBy('nama_cabang')->get();

        return view('laporan.surat-permintaan-bulanan', compact('suratPermintaans', 'cabangs', 'month', 'summary'));
    }

    public function printSuratPermintaanBulanan(Request $request)
    {
        $month = $this->normalizeMonth($request->get('month', now()->format('Y-m')));
        $query = $this->buildSuratPermintaanBulananQuery($request, $month);

        $suratPermintaans = $query->latest()->get();

        $summary = [
            'total' => $suratPermintaans->count(),
            'diajukan' => $suratPermintaans->where('status', 'diajukan')->count(),
            'disetujui' => $suratPermintaans->whereIn('status', ['disetujui', 'disetujui_kepala_cabang', 'disetujui_ra', 'disetujui_manager', 'selesai'])->count(),
            'ditolak' => $suratPermintaans->where('status', 'ditolak')->count(),
        ];

        return view('laporan.surat-permintaan-bulanan-print', compact('suratPermintaans', 'month', 'summary'));
    }

    public function exportSuratPermintaanBulanan(Request $request)
    {
        $month = $this->normalizeMonth($request->get('month', now()->format('Y-m')));
        $filters = $request->only(['status', 'cabang_id', 'search']);

        return Excel::download(
            new SuratPermintaanBulananExport($month, $filters),
            'laporan-surat-permintaan-bulanan-' . date('YmdHis') . '.xlsx'
        );
    }

    public function pdfSuratPermintaanBulanan(Request $request)
    {
        $month = $this->normalizeMonth($request->get('month', now()->format('Y-m')));
        $query = $this->buildSuratPermintaanBulananQuery($request, $month);

        $suratPermintaans = $query->latest()->get();

        $summary = [
            'total' => $suratPermintaans->count(),
            'diajukan' => $suratPermintaans->where('status', 'diajukan')->count(),
            'disetujui' => $suratPermintaans->whereIn('status', ['disetujui', 'disetujui_kepala_cabang', 'disetujui_ra', 'disetujui_manager', 'selesai'])->count(),
            'ditolak' => $suratPermintaans->where('status', 'ditolak')->count(),
        ];

        $pdf = PDF::loadView('laporan.surat-permintaan-bulanan-pdf', compact('suratPermintaans', 'month', 'summary'));

        return $pdf->download('laporan-surat-permintaan-bulanan-' . date('YmdHis') . '.pdf');
    }

    public function exportSuratPermintaan(Request $request)
    {
        $filters = $request->only(['status', 'date_from', 'date_to']);
        return Excel::download(new SuratPermintaanExport($filters), 'laporan-surat-permintaan-' . date('YmdHis') . '.xlsx');
    }

    public function exportStok()
    {
        return Excel::download(new StokBarangExport(), 'laporan-stok-barang-' . date('YmdHis') . '.xlsx');
    }

    public function pdfSuratPermintaan(Request $request)
    {
        $query = SuratPermintaan::with(['cabang', 'user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $suratPermintaans = $query->latest()->get();
        
        $pdf = PDF::loadView('laporan.surat-permintaan-pdf', compact('suratPermintaans'));
        return $pdf->download('laporan-surat-permintaan-' . date('YmdHis') . '.pdf');
    }

    private function normalizeMonth(string $month): string
    {
        return preg_match('/^\d{4}-\d{2}$/', $month) ? $month : now()->format('Y-m');
    }

    private function buildKartuStokQuery(Request $request)
    {
        $query = Barang::with(['kategori', 'satuan'])->where('is_active', true);

        if ($request->filled('jenis') && in_array($request->jenis, ['atk', 'material_promosi'])) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->filled('stock_status')) {
            if ($request->stock_status === 'low') {
                $query->whereRaw('stok <= minimal_stok');
            }

            if ($request->stock_status === 'normal') {
                $query->whereRaw('stok > minimal_stok');
            }
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', "%{$search}%")
                    ->orWhere('nama_barang', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    private function buildSuratPermintaanBulananQuery(Request $request, string $month)
    {
        [$year, $monthNum] = explode('-', $month);

        $query = SuratPermintaan::with(['cabang', 'user'])
            ->whereYear('tanggal', (int) $year)
            ->whereMonth('tanggal', (int) $monthNum);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('cabang_id')) {
            $query->where('cabang_id', $request->cabang_id);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nomor_sp', 'like', "%{$search}%")
                    ->orWhere('keperluan', 'like', "%{$search}%");
            });
        }

        return $query;
    }
}
