<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Barang;
use App\Models\SuratPermintaan;
use App\Models\SuratJalan;
use App\Models\SuratPembelian;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct(
        protected StockService $stockService
    ) {}

    public function index()
    {
        $user = Auth::user();
        
        if ($user->isSuperAdmin()) {
            return $this->superAdminDashboard();
        } elseif ($user->isManager()) {
            return $this->managerDashboard();
        } elseif ($user->isKepalaReportAnalyst()) {
            return $this->kepalaReportAnalystDashboard();
        } elseif ($user->isKepalaCabang()) {
            return $this->kepalaCabangDashboard();
        } elseif ($user->isStaffOC()) {
            return $this->staffOcDashboard();
        } elseif ($user->isCabang()) {
            return $this->cabangDashboard();
        }

        return view('dashboard.index');
    }

    protected function superAdminDashboard()
    {
        // Monthly trend data for SP (6 bulan, selalu lengkap)
        $startMonth = now()->copy()->subMonths(5)->startOfMonth();
        $monthKeys = collect(range(5, 0))->map(function ($offset) {
            return now()->copy()->subMonths($offset)->format('Y-m');
        });

        $monthlyTrendMap = SuratPermintaan::select(
                DB::raw('DATE_FORMAT(COALESCE(tanggal, created_at), "%Y-%m") as ym'),
                DB::raw('count(*) as total')
            )
            ->whereRaw('COALESCE(tanggal, created_at) >= ?', [$startMonth])
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $monthlyTrendLabels = $monthKeys->map(function ($ym) {
            return \Carbon\Carbon::createFromFormat('Y-m', $ym)->translatedFormat('M Y');
        })->values();

        $monthlyTrendValues = $monthKeys->map(function ($ym) use ($monthlyTrendMap) {
            return (int) ($monthlyTrendMap[$ym] ?? 0);
        })->values();

        $monthlySjTrendMap = SuratJalan::select(
                DB::raw('DATE_FORMAT(COALESCE(tanggal, created_at), "%Y-%m") as ym'),
                DB::raw('count(*) as total')
            )
            ->whereRaw('COALESCE(tanggal, created_at) >= ?', [$startMonth])
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $monthlySjTrendValues = $monthKeys->map(function ($ym) use ($monthlySjTrendMap) {
            return (int) ($monthlySjTrendMap[$ym] ?? 0);
        })->values();

        // SP by status for pie chart
        $spByStatus = SuratPermintaan::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();

        $spStatusFocus = [
            'ditolak' => (int) ($spByStatus->firstWhere('status', 'ditolak')->total ?? 0),
            'diajukan' => (int) ($spByStatus->firstWhere('status', 'diajukan')->total ?? 0),
            'selesai' => (int) ($spByStatus->firstWhere('status', 'selesai')->total ?? 0),
        ];

        // Top 10 most requested items
        $topBarang = DB::table('surat_permintaan_details')
            ->join('barangs', 'surat_permintaan_details.barang_id', '=', 'barangs.id')
            ->select('barangs.nama_barang as nama', DB::raw('SUM(surat_permintaan_details.qty_diminta) as total'))
            ->groupBy('barangs.id', 'barangs.nama_barang')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();

        $data = [
            'total_sp' => SuratPermintaan::count(),
            'total_sp_pending' => SuratPermintaan::whereIn('status', ['diajukan', 'disetujui_kepala_cabang', 'disetujui_ra'])->count(),
            'total_cabang' => \App\Models\Cabang::where('is_active', true)->count(),
            'total_barang' => Barang::where('is_active', true)->count(),
            'total_stok' => Barang::where('is_active', true)->sum('stok'),
            'low_stock_count' => Barang::whereRaw('stok <= minimal_stok')->where('is_active', true)->count(),
            
            'monthly_trend_labels' => $monthlyTrendLabels,
            'monthly_trend_values' => $monthlyTrendValues,
            'monthly_sj_trend_values' => $monthlySjTrendValues,
            'sp_by_status' => $spByStatus,
            'sp_status_focus' => $spStatusFocus,
            'top_barang' => $topBarang,
            
            'recent_sp' => SuratPermintaan::with(['cabang', 'user'])
                ->latest()
                ->limit(10)
                ->get(),
            
            'low_stock_items' => $this->stockService->getLowStockItems(10),
            
            'sp_per_cabang' => SuratPermintaan::select('cabang_id', DB::raw('count(*) as total'))
                ->with('cabang:id,nama_cabang')
                ->groupBy('cabang_id')
                ->orderBy('total', 'desc')
                ->limit(10)
                ->get(),
        ];

        return view('dashboard.super-admin', $data);
    }

    protected function managerDashboard()
    {
        $data = [
            'stats' => [
                'total_sp' => SuratPermintaan::count(),
                'pending_approval' => SuratPermintaan::where('status', 'disetujui_ra')->count(),
                'total_sj' => SuratJalan::count(),
                'total_users' => User::where('is_active', true)->count(),
                'total_sp_this_month' => SuratPermintaan::whereMonth('tanggal', now()->month)->whereYear('tanggal', now()->year)->count(),
            ],
            
            'recentSP' => SuratPermintaan::with(['cabang', 'user'])
                ->whereDate('created_at', today())
                ->latest()
                ->limit(5)
                ->get(),
            
            'sp_waiting_approval' => SuratPermintaan::where('status', 'disetujui_ra')->count(),
            'spb_waiting_approval' => SuratPembelian::where('status', 'diajukan')->count(),
            'sj_waiting_approval' => SuratJalan::where('status', 'menunggu_approval')->count(),
            
            'sp_approved_today' => SuratPermintaan::whereIn('status', ['disetujui', 'disetujui_manager'])
                ->whereDate('updated_at', today())
                ->count(),
            
            'total_sp_this_month' => SuratPermintaan::whereMonth('tanggal', now()->month)
                ->whereYear('tanggal', now()->year)
                ->count(),
            
            'pending_sp' => SuratPermintaan::where('status', 'disetujui_ra')
                ->with(['cabang', 'user'])
                ->latest()
                ->limit(10)
                ->get(),
            
            'pending_spb' => SuratPembelian::where('status', 'diajukan')
                ->with('createdBy')
                ->latest()
                ->limit(10)
                ->get(),

            'pending_sj' => SuratJalan::where('status', 'menunggu_approval')
                ->with(['cabang', 'suratPermintaan'])
                ->latest()
                ->limit(10)
                ->get(),
            
            'sp_per_cabang' => SuratPermintaan::select('cabang_id', DB::raw('count(*) as total'))
                ->with('cabang:id,nama_cabang')
                ->whereMonth('tanggal', now()->month)
                ->groupBy('cabang_id')
                ->orderBy('total', 'desc')
                ->limit(10)
                ->get(),
            
            'recent_sj' => SuratJalan::with(['cabang', 'suratPermintaan'])
                ->whereDate('created_at', today())
                ->latest()
                ->limit(5)
                ->get(),

            'new_sp_count' => SuratPermintaan::where('created_at', '>=', now()->subHours(24))
                ->whereNotIn('status', ['disetujui_manager', 'selesai', 'ditolak', 'revisi'])
                ->count(),
            'new_sj_count' => SuratJalan::where('created_at', '>=', now()->subHours(24))
                ->whereNotIn('status', ['disetujui_manager', 'selesai', 'diterima'])
                ->count(),
            'new_sp_today' => SuratPermintaan::whereDate('created_at', today())
                ->whereNotIn('status', ['disetujui_manager', 'selesai', 'ditolak', 'revisi'])
                ->count(),
            'new_sj_today' => SuratJalan::whereDate('created_at', today())
                ->whereNotIn('status', ['disetujui_manager', 'selesai', 'diterima'])
                ->count(),
        ];

        return view('dashboard.manager', $data);
    }

    protected function kepalaReportAnalystDashboard()
    {
        $query = SuratPermintaan::query();
        
        $data = [
            'sp_waiting_approval' => (clone $query)->where('status', 'disetujui_kepala_cabang')->count(),
            
            'sp_approved_this_month' => (clone $query)->where('status', 'disetujui_ra')
                ->whereMonth('approved_at_ra', now()->month)
                ->count(),
            
            'total_sp_this_month' => (clone $query)->whereMonth('tanggal', now()->month)->count(),
            
            'pending_sp' => (clone $query)->where('status', 'disetujui_kepala_cabang')
                ->with(['cabang', 'user'])
                ->latest()
                ->limit(10)
                ->get(),
            
            'recent_sp' => (clone $query)
                ->whereIn('status', ['disetujui_kepala_cabang', 'disetujui_ra'])
                ->with(['cabang', 'user'])
                ->latest()
                ->limit(10)
                ->get(),
            
            'sp_by_status' => (clone $query)
                ->select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->get()
                ->pluck('total', 'status'),
        ];

        return view('dashboard.kepala-ra', $data);
    }

    protected function kepalaCabangDashboard()
    {
        $user = Auth::user();
        
        $query = SuratPermintaan::where('cabang_id', $user->cabang_id);
        
        $data = [
            'total_sp' => (clone $query)->count(),
            'sp_draft' => (clone $query)->where('status', 'draft')->count(),
            'sp_waiting_approval' => (clone $query)->where('status', 'diajukan')->count(),
            'sp_approved_this_month' => (clone $query)
                ->where('status', '!=', 'draft')
                ->whereMonth('tanggal', now()->month)
                ->count(),
            
            'pending_sp' => (clone $query)->where('status', 'diajukan')
                ->with(['user'])
                ->latest()
                ->limit(10)
                ->get(),
            
            'recent_sp' => (clone $query)
                ->with(['user'])
                ->latest()
                ->limit(10)
                ->get(),
            
            'sp_by_status' => (clone $query)
                ->select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->get()
                ->pluck('total', 'status'),
        ];

        return view('dashboard.kepala-cabang', $data);
    }

    protected function staffOcDashboard()
    {
        // === STAT CARDS ===
        // SP siap dibuatkan SJ (sudah disetujui_manager tapi belum ada SJ)
        $sp_siap_sj = SuratPermintaan::where('status', 'disetujui_manager')
            ->doesntHave('suratJalan')->count();

        // SP menunggu diteruskan / approval manager (sudah disetujui RA, belum diteruskan)
        $sp_waiting_manager = SuratPermintaan::where('status', 'disetujui_ra')->whereNull('forwarded_to_manager_at')->count();

        // SJ menunggu approval manager
        $sj_menunggu_approval = SuratJalan::where('status', 'menunggu_approval')->count();

        // SJ sudah disetujui manager, siap dikirim
        $sj_siap_kirim = SuratJalan::where('status', 'disetujui_manager')->count();

        // SJ sedang dikirim
        $sj_dikirim = SuratJalan::where('status', 'dikirim')->count();

        // Stok rendah
        $stok_rendah = Barang::whereRaw('stok <= minimal_stok')->where('is_active', true)->count();

        // SP selesai bulan ini
        $sp_selesai_bulan_ini = SuratPermintaan::where('status', 'selesai')
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->count();

        // Total SP diproses bulan ini (semua status aktif)
        $total_sp_bulan_ini = SuratPermintaan::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)->count();

        // === TABEL SP SIAP DIBUATKAN SJ ===
        $sp_ready_list = SuratPermintaan::where('status', 'disetujui_manager')
            ->doesntHave('suratJalan')
            ->with(['cabang', 'user'])
            ->latest('tanggal')->get();

        // === TABEL SP MENUNGGU APPROVAL MANAGER (disetujui RA, belum diteruskan ke Manager) ===
        $sp_forward_list = SuratPermintaan::where('status', 'disetujui_ra')
            ->whereNull('forwarded_to_manager_at')
            ->with(['cabang', 'user'])
            ->latest('tanggal')->get();

        // === TABEL SJ MENUNGGU APPROVAL MANAGER ===
        $sj_pending_approval_list = SuratJalan::where('status', 'menunggu_approval')
            ->with(['cabang', 'suratPermintaan', 'createdBy'])
            ->latest()->get();

        // === TABEL SJ SIAP KIRIM ===
        $sj_approved_list = SuratJalan::where('status', 'disetujui_manager')
            ->with(['cabang', 'suratPermintaan', 'createdBy'])
            ->latest()->get();

        // === TABEL SJ SEDANG DIKIRIM ===
        $sj_on_delivery_list = SuratJalan::where('status', 'dikirim')
            ->with(['cabang', 'suratPermintaan'])
            ->latest()->get();

        // === STOK RENDAH ===
        $low_stock_items = $this->stockService->getLowStockItems(10);

        // === RIWAYAT SJ TERBARU (semua status) ===
        $sj_recent = SuratJalan::with(['cabang', 'suratPermintaan'])
            ->latest()->limit(50)->get();

        // === AKTIVITAS SP TERBARU ===
        $sp_recent = SuratPermintaan::whereIn('status', [
            'disetujui_ra', 'disetujui_manager', 'diproses_oc', 'selesai'
        ])->with(['cabang', 'user'])->latest()->limit(50)->get();

        // === DATA CHART (6 BULAN TERAKHIR) ===
        $startMonth = now()->copy()->subMonths(5)->startOfMonth();
        $monthKeys = collect(range(5, 0))->map(function ($offset) {
            return now()->copy()->subMonths($offset)->format('Y-m');
        });

        $spTrendMap = SuratPermintaan::select(
                DB::raw('DATE_FORMAT(tanggal, "%Y-%m") as ym'),
                DB::raw('count(*) as total')
            )
            ->where('tanggal', '>=', $startMonth)
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $sjTrendMap = SuratJalan::select(
                DB::raw('DATE_FORMAT(tanggal, "%Y-%m") as ym'),
                DB::raw('count(*) as total')
            )
            ->where('tanggal', '>=', $startMonth)
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $chart_month_labels = $monthKeys->map(function ($ym) {
            return \Carbon\Carbon::createFromFormat('Y-m', $ym)->translatedFormat('M Y');
        })->values();

        $chart_sp_trend = $monthKeys->map(function ($ym) use ($spTrendMap) {
            return (int) ($spTrendMap[$ym] ?? 0);
        })->values();

        $chart_sj_trend = $monthKeys->map(function ($ym) use ($sjTrendMap) {
            return (int) ($sjTrendMap[$ym] ?? 0);
        })->values();

        $chart_sp_by_status = SuratPermintaan::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();

        $data = compact(
            'sp_siap_sj', 'sp_waiting_manager', 'sj_menunggu_approval',
            'sj_siap_kirim', 'sj_dikirim', 'stok_rendah',
            'sp_selesai_bulan_ini', 'total_sp_bulan_ini',
            'sp_ready_list', 'sp_forward_list', 'sj_pending_approval_list',
            'sj_approved_list', 'sj_on_delivery_list',
            'low_stock_items', 'sj_recent', 'sp_recent',
            'chart_month_labels', 'chart_sp_trend', 'chart_sj_trend', 'chart_sp_by_status'
        );

        return view('dashboard.staff-oc', $data);
    }

    protected function cabangDashboard()
    {
        $user = Auth::user();
        
        $data = [
            'total_sp' => SuratPermintaan::where('user_id', $user->id)->count(),
            'sp_draft' => SuratPermintaan::where('user_id', $user->id)->where('status', 'draft')->count(),
            'sp_pending' => SuratPermintaan::where('user_id', $user->id)
                ->whereIn('status', ['diajukan', 'diproses_oc'])
                ->count(),
            'sp_completed' => SuratPermintaan::where('user_id', $user->id)
                ->where('status', 'selesai')
                ->count(),
            
            'my_sp' => SuratPermintaan::where('user_id', $user->id)
                ->latest()
                ->limit(10)
                ->get(),
            
            'sp_by_status' => SuratPermintaan::where('user_id', $user->id)
                ->select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->get()
                ->pluck('total', 'status'),
            
            'recent_sj' => SuratJalan::where('cabang_id', $user->cabang_id)
                ->with('suratPermintaan')
                ->latest()
                ->limit(5)
                ->get(),
        ];

        return view('dashboard.cabang', $data);
    }
}
