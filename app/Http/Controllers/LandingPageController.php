<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Cabang;
use App\Models\Kategori;
use App\Models\SuratJalan;
use App\Models\SuratPembelian;
use App\Models\SuratPermintaan;
use Illuminate\Support\Facades\DB;

class LandingPageController extends Controller
{
    public function index()
    {
        $now = now();
        $startMonth = now()->copy()->subMonths(5)->startOfMonth();
        $monthKeys = collect(range(5, 0))->map(function ($offset) {
            return now()->copy()->subMonths($offset)->format('Y-m');
        });

        $activeBarang = Barang::query()->where('is_active', true);
        $atkBarang = (clone $activeBarang)->where('jenis', 'atk');
        $matpromBarang = (clone $activeBarang)->where('jenis', 'material_promosi');

        $totalAtkBarang = (clone $atkBarang)->count();
        $totalMatpromBarang = (clone $matpromBarang)->count();

        $atkMonthlyMap = Barang::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as ym'),
                DB::raw('count(*) as total')
            )
            ->where('is_active', true)
            ->where('jenis', 'atk')
            ->where('created_at', '>=', $startMonth)
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $matpromMonthlyMap = Barang::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as ym'),
                DB::raw('count(*) as total')
            )
            ->where('is_active', true)
            ->where('jenis', 'material_promosi')
            ->where('created_at', '>=', $startMonth)
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $labels = $monthKeys->map(function ($ym) {
            return \Carbon\Carbon::createFromFormat('Y-m', $ym)->translatedFormat('M Y');
        })->values();

        $atkTrend = $monthKeys->map(function ($ym) use ($atkMonthlyMap) {
            return (int) ($atkMonthlyMap[$ym] ?? 0);
        })->values();

        $matpromTrend = $monthKeys->map(function ($ym) use ($matpromMonthlyMap) {
            return (int) ($matpromMonthlyMap[$ym] ?? 0);
        })->values();

        $totalTrend = $monthKeys->map(function ($ym) use ($atkMonthlyMap, $matpromMonthlyMap) {
            return (int) (($atkMonthlyMap[$ym] ?? 0) + ($matpromMonthlyMap[$ym] ?? 0));
        })->values();

        $kategoriAktif = Kategori::query()->where('is_active', true);
        $atkKategori = (clone $kategoriAktif)->where('jenis', 'atk')->count();
        $matpromKategori = (clone $kategoriAktif)->where('jenis', 'material_promosi')->count();

        $statusFocus = [
            'ATK' => $totalAtkBarang,
            'MATPROM' => $totalMatpromBarang,
            'Kategori ATK' => $atkKategori,
            'Kategori MATPROM' => $matpromKategori,
        ];

        $atkLowStock = (clone $atkBarang)->whereRaw('stok <= minimal_stok')->count();
        $matpromLowStock = (clone $matpromBarang)->whereRaw('stok <= minimal_stok')->count();

        $statusDetailed = [
            'ATK Normal' => max(0, $totalAtkBarang - $atkLowStock),
            'ATK Stok Rendah' => $atkLowStock,
            'MATPROM Normal' => max(0, $totalMatpromBarang - $matpromLowStock),
            'MATPROM Stok Rendah' => $matpromLowStock,
        ];

        $atkCurrentMonth = Barang::whereYear('created_at', $now->year)
            ->whereMonth('created_at', $now->month)
            ->where('is_active', true)
            ->where('jenis', 'atk')
            ->count();

        $atkPreviousMonth = Barang::whereYear('created_at', $now->copy()->subMonth()->year)
            ->whereMonth('created_at', $now->copy()->subMonth()->month)
            ->where('is_active', true)
            ->where('jenis', 'atk')
            ->count();

        $matpromCurrentMonth = Barang::whereYear('created_at', $now->year)
            ->whereMonth('created_at', $now->month)
            ->where('is_active', true)
            ->where('jenis', 'material_promosi')
            ->count();

        $matpromPreviousMonth = Barang::whereYear('created_at', $now->copy()->subMonth()->year)
            ->whereMonth('created_at', $now->copy()->subMonth()->month)
            ->where('is_active', true)
            ->where('jenis', 'material_promosi')
            ->count();

        $growthPercent = function (int $current, int $previous): float {
            if ($previous <= 0) {
                return $current > 0 ? 100.0 : 0.0;
            }
            return round((($current - $previous) / $previous) * 100, 1);
        };

        $atkGrowth = $growthPercent($atkCurrentMonth, $atkPreviousMonth);
        $matpromGrowth = $growthPercent($matpromCurrentMonth, $matpromPreviousMonth);

        $categoryPerformance = Barang::query()
            ->join('kategoris', 'kategoris.id', '=', 'barangs.kategori_id')
            ->select('kategoris.nama_kategori', 'kategoris.jenis', DB::raw('count(barangs.id) as total'))
            ->where('barangs.is_active', true)
            ->where('kategoris.is_active', true)
            ->groupBy('kategoris.id', 'kategoris.nama_kategori', 'kategoris.jenis')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $topMasterItems = Barang::query()
            ->where('is_active', true)
            ->select('nama_barang', 'jenis', 'stok', 'minimal_stok')
            ->orderByDesc('stok')
            ->limit(6)
            ->get();

        $lowStockItems = Barang::query()
            ->where('is_active', true)
            ->whereRaw('stok <= minimal_stok')
            ->orderByRaw('(minimal_stok - stok) desc')
            ->limit(6)
            ->get(['kode_barang', 'nama_barang', 'stok', 'minimal_stok']);

        $stockCheckItems = Barang::query()
            ->with(['kategori'])
            ->where('is_active', true)
            ->select('id', 'kode_barang', 'nama_barang', 'jenis', 'stok', 'minimal_stok', 'kategori_id')
            ->orderByRaw('(stok <= minimal_stok) desc')
            ->orderByRaw('(minimal_stok - stok) desc')
            ->orderBy('nama_barang')
            ->limit(14)
            ->get();

        $recentSP = SuratPermintaan::query()
            ->with(['cabang'])
            ->latest()
            ->limit(5)
            ->get(['id', 'nomor_sp', 'status', 'cabang_id', 'created_at']);

        $recentSJ = SuratJalan::query()
            ->with(['cabang'])
            ->latest()
            ->limit(5)
            ->get(['id', 'nomor_sj', 'status', 'cabang_id', 'created_at']);

        $recentSPB = SuratPembelian::query()
            ->latest()
            ->limit(5)
            ->get(['id', 'nomor_spb', 'status', 'created_at']);

        $totalSP = SuratPermintaan::count();
        $totalMasterStock = (int) ((clone $activeBarang)->sum('stok'));
        $atkStock = (int) ((clone $atkBarang)->sum('stok'));
        $matpromStock = (int) ((clone $matpromBarang)->sum('stok'));

        return view('landing', [
            'headline' => 'Master Barang Intelligence: ATK & MATPROM',
            'totalSP' => $totalSP,
            'totalSJ' => SuratJalan::count(),
            'totalSPB' => SuratPembelian::count(),
            'totalCabang' => Cabang::where('is_active', true)->count(),
            'totalBarang' => Barang::where('is_active', true)->count(),
            'lowStockCount' => Barang::where('is_active', true)->whereRaw('stok <= minimal_stok')->count(),
            'totalAtkBarang' => $totalAtkBarang,
            'totalMatpromBarang' => $totalMatpromBarang,
            'atkKategori' => $atkKategori,
            'matpromKategori' => $matpromKategori,
            'totalMasterStock' => $totalMasterStock,
            'atkStock' => $atkStock,
            'matpromStock' => $matpromStock,
            'atkCurrentMonth' => $atkCurrentMonth,
            'matpromCurrentMonth' => $matpromCurrentMonth,
            'atkGrowth' => $atkGrowth,
            'matpromGrowth' => $matpromGrowth,
            'chartLabels' => $labels,
            'atkTrend' => $atkTrend,
            'matpromTrend' => $matpromTrend,
            'totalTrend' => $totalTrend,
            'statusFocus' => $statusFocus,
            'statusDetailed' => $statusDetailed,
            'categoryPerformance' => $categoryPerformance,
            'topMasterItems' => $topMasterItems,
            'lowStockItems' => $lowStockItems,
            'stockCheckItems' => $stockCheckItems,
            'recentSP' => $recentSP,
            'recentSJ' => $recentSJ,
            'recentSPB' => $recentSPB,
        ]);
    }
}
