@php
    $menuPrefix = $menuPrefix ?? 'main';
    $isMasterDataOpen = request()->routeIs('barang.*') || request()->routeIs('kategori.*') || request()->routeIs('satuan.*') || request()->routeIs('cabang.*') || request()->routeIs('users.*');
    $isSettingsOpen = request()->routeIs('approval-flows.*') || request()->routeIs('settings.*') || request()->routeIs('backup.*');
    $isLaporanOpen = request()->routeIs('laporan.surat-permintaan*')
        || request()->routeIs('laporan.surat-permintaan-bulanan*')
        || request()->routeIs('laporan.kartu-stok*')
        || request()->routeIs('laporan.activity-log*');
@endphp

<ul class="nav nav-pills flex-column gap-1 app-sidebar-nav">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : 'link-body-emphasis' }}" href="{{ route('dashboard') }}">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>
    </li>

    @if(auth()->user()->hasAnyRole(['super_admin', 'manager', 'kepala_report_analyst', 'kepala_cabang', 'staff_oc', 'cabang']))
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('surat-permintaan.*') ? 'active' : 'link-body-emphasis' }}" href="{{ route('surat-permintaan.index') }}">
            <i class="bi bi-file-earmark-text"></i>
            <span>Surat Permintaan</span>
        </a>
    </li>
    @endif

    @if(auth()->user()->hasAnyRole(['super_admin', 'staff_oc', 'manager']))
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('surat-jalan.*') ? 'active' : 'link-body-emphasis' }}" href="{{ route('surat-jalan.index') }}">
            <i class="bi bi-truck"></i>
            <span>Surat Jalan</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('surat-pembelian.*') ? 'active' : 'link-body-emphasis' }}" href="{{ route('surat-pembelian.index') }}">
            <i class="bi bi-cart"></i>
            <span>Surat Pembelian</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('stok.*') ? 'active' : 'link-body-emphasis' }}" href="{{ route('stok.index') }}">
            <i class="bi bi-box-seam"></i>
            <span>Manajemen Stok</span>
        </a>
    </li>
    @endif

    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('ttd.*') ? 'active' : 'link-body-emphasis' }}" href="{{ route('ttd.index') }}">
            <i class="bi bi-pen"></i>
            <span>TTD Digital</span>
            @php $pendingTtd = \App\Models\SignatureRequest::where('user_id', auth()->id())->where('status', 'menunggu')->count(); @endphp
            @if($pendingTtd > 0)
                <span class="badge text-bg-danger ml-auto">{{ $pendingTtd }}</span>
            @endif
        </a>
    </li>

    @if(auth()->user()->hasAnyRole(['super_admin', 'manager', 'kepala_report_analyst', 'kepala_cabang', 'staff_oc', 'cabang']))
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('cabang.map') ? 'active' : 'link-body-emphasis' }}" href="{{ route('cabang.map') }}">
            <i class="bi bi-geo-alt"></i>
            <span>Peta Cabang</span>
        </a>
    </li>
    @endif

    @if(auth()->user()->hasAnyRole(['super_admin']))
    <li class="nav-item mt-3 pt-2 border-top">
        <button class="nav-link sidebar-dropdown-toggle {{ $isMasterDataOpen ? 'is-open' : 'link-body-emphasis' }}" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $menuPrefix }}-master-data" aria-expanded="{{ $isMasterDataOpen ? 'true' : 'false' }}" aria-controls="{{ $menuPrefix }}-master-data">
            <i class="bi bi-collection"></i>
            <span>Master Data</span>
            <i class="bi bi-chevron-down sidebar-dropdown-caret ml-auto"></i>
        </button>
        <div id="{{ $menuPrefix }}-master-data" class="collapse {{ $isMasterDataOpen ? 'show' : '' }} sidebar-submenu-wrap mt-1">
            <ul class="nav flex-column sidebar-submenu">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('barang.*') ? 'active' : 'link-body-emphasis' }}" href="{{ route('barang.index') }}">
                        <i class="bi bi-box"></i>
                        <span>Barang</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : 'link-body-emphasis' }}" href="{{ route('kategori.index') }}">
                        <i class="bi bi-tags"></i>
                        <span>Kategori</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('satuan.*') ? 'active' : 'link-body-emphasis' }}" href="{{ route('satuan.index') }}">
                        <i class="bi bi-calculator"></i>
                        <span>Satuan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('cabang.*') ? 'active' : 'link-body-emphasis' }}" href="{{ route('cabang.index') }}">
                        <i class="bi bi-pin-map-fill"></i>
                        <span>Cabang</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : 'link-body-emphasis' }}" href="{{ route('users.index') }}">
                        <i class="bi bi-people"></i>
                        <span>Users</span>
                    </a>
                </li>
            </ul>
        </div>
    </li>

    <li class="nav-item mt-2">
        <button class="nav-link sidebar-dropdown-toggle {{ $isSettingsOpen ? 'is-open' : 'link-body-emphasis' }}" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $menuPrefix }}-settings" aria-expanded="{{ $isSettingsOpen ? 'true' : 'false' }}" aria-controls="{{ $menuPrefix }}-settings">
            <i class="bi bi-sliders"></i>
            <span>Pengaturan</span>
            <i class="bi bi-chevron-down sidebar-dropdown-caret ml-auto"></i>
        </button>
        <div id="{{ $menuPrefix }}-settings" class="collapse {{ $isSettingsOpen ? 'show' : '' }} sidebar-submenu-wrap mt-1">
            <ul class="nav flex-column sidebar-submenu">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('approval-flows.*') ? 'active' : 'link-body-emphasis' }}" href="{{ route('approval-flows.index') }}">
                        <i class="bi bi-diagram-3"></i>
                        <span>Approval Flow</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : 'link-body-emphasis' }}" href="{{ route('settings.index') }}">
                        <i class="bi bi-gear"></i>
                        <span>System Settings</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('backup.*') ? 'active' : 'link-body-emphasis' }}" href="{{ route('backup.index') }}">
                        <i class="bi bi-hdd"></i>
                        <span>Backup Management</span>
                    </a>
                </li>
            </ul>
        </div>
    </li>
    @endif

    @if(auth()->user()->hasAnyRole(['super_admin', 'manager', 'staff_oc']))
    <li class="nav-item mt-3 pt-2 border-top">
        <button class="nav-link sidebar-dropdown-toggle {{ $isLaporanOpen ? 'is-open' : 'link-body-emphasis' }}" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $menuPrefix }}-reports" aria-expanded="{{ $isLaporanOpen ? 'true' : 'false' }}" aria-controls="{{ $menuPrefix }}-reports">
            <i class="bi bi-bar-chart"></i>
            <span>Laporan</span>
            <i class="bi bi-chevron-down sidebar-dropdown-caret ml-auto"></i>
        </button>
        <div id="{{ $menuPrefix }}-reports" class="collapse {{ $isLaporanOpen ? 'show' : '' }} sidebar-submenu-wrap mt-1">
            <ul class="nav flex-column sidebar-submenu">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('laporan.surat-permintaan') ? 'active' : 'link-body-emphasis' }}" href="{{ route('laporan.surat-permintaan') }}">
                        <i class="bi bi-graph-up"></i>
                        <span>Laporan SP</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('laporan.surat-permintaan-bulanan*') ? 'active' : 'link-body-emphasis' }}" href="{{ route('laporan.surat-permintaan-bulanan') }}">
                        <i class="bi bi-calendar3"></i>
                        <span>Laporan SP Bulanan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('laporan.kartu-stok*') ? 'active' : 'link-body-emphasis' }}" href="{{ route('laporan.kartu-stok') }}">
                        <i class="bi bi-card-list"></i>
                        <span>Laporan Kartu Stok</span>
                    </a>
                </li>
                @if(auth()->user()->hasAnyRole(['super_admin', 'manager']))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('laporan.activity-log') ? 'active' : 'link-body-emphasis' }}" href="{{ route('laporan.activity-log') }}">
                        <i class="bi bi-activity"></i>
                        <span>Activity Log</span>
                    </a>
                </li>
                @endif
            </ul>
        </div>
    </li>
    @endif
</ul>