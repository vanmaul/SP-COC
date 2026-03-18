<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'COCMS') }} - Public Insight Landing</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --lp-bg: #f5efe3;
            --lp-bg-elev: #fffaf2;
            --lp-text: #1f2a37;
            --lp-muted: #5d6c7b;
            --lp-primary: #0e8f7f;
            --lp-primary-dark: #0a6f63;
            --lp-accent: #f28c22;
            --lp-accent-soft: #ffe7ca;
            --lp-border: rgba(48, 71, 88, 0.16);
            --lp-card-shadow: 0 18px 40px rgba(14, 29, 39, 0.12);
            --lp-radius-lg: 22px;
            --lp-radius-md: 14px;
        }

        [data-theme="dark"] {
            --lp-bg: #0f1824;
            --lp-bg-elev: #121f2e;
            --lp-text: #e7edf5;
            --lp-muted: #94a5b8;
            --lp-primary: #1bc3ad;
            --lp-primary-dark: #149986;
            --lp-accent: #ffb35f;
            --lp-accent-soft: #49341d;
            --lp-border: rgba(149, 166, 186, 0.22);
            --lp-card-shadow: 0 20px 44px rgba(0, 0, 0, 0.45);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--lp-text);
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
            background:
                radial-gradient(560px 280px at 5% -8%, rgba(242, 140, 34, 0.20), transparent 70%),
                radial-gradient(620px 320px at 102% -12%, rgba(14, 143, 127, 0.18), transparent 72%),
                var(--lp-bg);
            overflow-x: hidden;
        }

        .orb {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
            transition: transform .08s linear;
        }

        .orb.a {
            width: 340px;
            height: 340px;
            left: -120px;
            top: 160px;
            background: radial-gradient(circle at 35% 30%, rgba(242, 140, 34, 0.33), rgba(242, 140, 34, 0.10) 66%, transparent 74%);
        }

        .orb.b {
            width: 420px;
            height: 420px;
            right: -150px;
            top: 100px;
            background: radial-gradient(circle at 44% 38%, rgba(14, 143, 127, 0.33), rgba(14, 143, 127, 0.10) 64%, transparent 74%);
        }

        .lp-nav {
            position: sticky;
            top: 0;
            z-index: 24;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--lp-border);
            background: color-mix(in srgb, var(--lp-bg) 92%, transparent);
        }

        .lp-brand {
            text-decoration: none;
            font-family: 'Sora', 'Plus Jakarta Sans', sans-serif;
            font-size: 1.28rem;
            font-weight: 800;
            letter-spacing: .02em;
            color: var(--lp-text);
        }

        .lp-chip {
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            padding: .34rem .6rem;
            border-radius: 999px;
            border: 1px solid color-mix(in srgb, var(--lp-primary) 35%, transparent);
            color: var(--lp-primary-dark);
            background: color-mix(in srgb, var(--lp-primary) 14%, transparent);
        }

        .btn-theme {
            width: 38px;
            height: 38px;
            border-radius: 999px;
            border: 1px solid var(--lp-border);
            background: color-mix(in srgb, var(--lp-bg-elev) 88%, transparent);
            color: var(--lp-text);
        }

        .btn-login,
        .btn-main,
        .btn-ghost {
            border-radius: 999px;
            font-weight: 700;
            font-size: .84rem;
            padding: .56rem 1rem;
        }

        .btn-login {
            border: 1px solid color-mix(in srgb, var(--lp-primary-dark) 35%, transparent);
            background: #fff;
            color: var(--lp-primary-dark);
        }

        [data-theme="dark"] .btn-login {
            background: var(--lp-bg-elev);
            color: var(--lp-text);
        }

        .btn-main {
            border: 0;
            color: #fff;
            background: linear-gradient(120deg, var(--lp-primary), #15b6a1);
            box-shadow: 0 12px 26px rgba(14, 143, 127, 0.36);
        }

        .btn-ghost {
            border: 1px solid var(--lp-border);
            color: var(--lp-text);
            background: color-mix(in srgb, var(--lp-bg-elev) 92%, transparent);
        }

        .hero {
            position: relative;
            z-index: 1;
            padding: 2.4rem 0 1.5rem;
        }

        .headline {
            margin: 0 0 .8rem;
            font-family: 'Sora', 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(1.75rem, 3vw, 3.1rem);
            line-height: 1.05;
            letter-spacing: -.02em;
            max-width: 820px;
        }

        .subline {
            margin: 0;
            max-width: 760px;
            color: var(--lp-muted);
            font-size: clamp(.94rem, 1.2vw, 1.03rem);
        }

        .stat-badges {
            display: flex;
            flex-wrap: wrap;
            gap: .5rem;
            margin-top: 1rem;
        }

        .stat-badge {
            border-radius: 999px;
            padding: .35rem .72rem;
            border: 1px solid var(--lp-border);
            font-size: .74rem;
            font-weight: 600;
            color: var(--lp-muted);
            background: color-mix(in srgb, var(--lp-bg-elev) 96%, transparent);
        }

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: .9rem;
            margin-top: 1.2rem;
        }

        .kpi {
            grid-column: span 6;
            border-radius: var(--lp-radius-md);
            border: 1px solid var(--lp-border);
            background: linear-gradient(170deg, color-mix(in srgb, var(--lp-bg-elev) 95%, transparent), color-mix(in srgb, var(--lp-bg-elev) 82%, transparent));
            padding: .9rem 1rem;
            box-shadow: 0 10px 20px rgba(17, 33, 44, 0.10);
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .kpi:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 26px rgba(17, 33, 44, 0.14);
        }

        .kpi .label {
            margin-bottom: .24rem;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--lp-muted);
        }

        .kpi .value {
            font-family: 'Sora', 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(1.18rem, 1.8vw, 1.72rem);
            font-weight: 700;
            line-height: 1.06;
        }

        .kpi .meta {
            margin-top: .16rem;
            font-size: .75rem;
            color: var(--lp-muted);
        }

        .detail-grid,
        .insight-grid,
        .extra-grid {
            margin-top: 1.2rem;
            display: grid;
            gap: .9rem;
            grid-template-columns: repeat(12, minmax(0, 1fr));
        }

        .card-block {
            border-radius: var(--lp-radius-lg);
            border: 1px solid var(--lp-border);
            background: linear-gradient(180deg, color-mix(in srgb, var(--lp-bg-elev) 96%, transparent), color-mix(in srgb, var(--lp-bg-elev) 84%, transparent));
            box-shadow: 0 14px 28px rgba(17, 33, 44, 0.10);
            overflow: hidden;
        }

        .block-head {
            padding: .84rem 1rem;
            border-bottom: 1px solid var(--lp-border);
            background: linear-gradient(90deg, color-mix(in srgb, var(--lp-accent) 12%, transparent), color-mix(in srgb, var(--lp-primary) 12%, transparent));
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: .6rem;
        }

        .block-title {
            margin: 0;
            font-size: .9rem;
            font-weight: 800;
        }

        .block-sub {
            font-size: .72rem;
            color: var(--lp-muted);
        }

        .block-body {
            padding: 1rem;
        }

        .lp-col-8 { grid-column: span 12; }
        .lp-col-4 { grid-column: span 12; }
        .lp-col-6 { grid-column: span 12; }
        .lp-col-12 { grid-column: span 12; }

        .list-clean {
            margin: 0;
            padding: 0;
            list-style: none;
            display: grid;
            gap: .6rem;
        }

        .mini-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: .6rem;
            padding: .55rem .65rem;
            border: 1px solid var(--lp-border);
            border-radius: 11px;
            background: color-mix(in srgb, var(--lp-bg-elev) 90%, transparent);
        }

        .mini-item .name {
            font-size: .82rem;
            font-weight: 600;
        }

        .mini-item .sub {
            font-size: .72rem;
            color: var(--lp-muted);
            margin-top: .1rem;
        }

        .mini-item .num {
            font-family: 'Sora', sans-serif;
            font-weight: 700;
            font-size: .9rem;
        }

        .table-wrap {
            overflow-x: auto;
        }

        .table-modern {
            width: 100%;
            border-collapse: collapse;
            font-size: .8rem;
        }

        .table-modern th {
            text-transform: uppercase;
            letter-spacing: .08em;
            font-size: .66rem;
            color: var(--lp-muted);
            font-weight: 700;
            border-bottom: 1px solid var(--lp-border);
            padding: .55rem .56rem;
            white-space: nowrap;
        }

        .table-modern td {
            border-bottom: 1px solid color-mix(in srgb, var(--lp-border) 60%, transparent);
            padding: .56rem;
            vertical-align: middle;
        }

        .jenis-chip {
            display: inline-flex;
            align-items: center;
            gap: .28rem;
            border-radius: 999px;
            padding: .16rem .5rem;
            font-size: .66rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
            border: 1px solid transparent;
        }

        .jenis-atk {
            color: #1358b8;
            background: #e7f0ff;
            border-color: #cfe2ff;
        }

        .jenis-mp {
            color: #0f7e4f;
            background: #e9fbf2;
            border-color: #c4f2da;
        }

        .table-modern tbody tr:nth-child(even) {
            background: color-mix(in srgb, var(--lp-bg-elev) 94%, transparent);
        }

        .table-modern tr:last-child td {
            border-bottom: 0;
        }

        .chart-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .42rem;
        }

        .chip-btn {
            border: 1px solid var(--lp-border);
            background: color-mix(in srgb, var(--lp-bg-elev) 92%, transparent);
            color: var(--lp-muted);
            border-radius: 999px;
            padding: .28rem .64rem;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .chip-btn.active {
            color: #fff;
            background: linear-gradient(120deg, var(--lp-primary), #13ab98);
            border-color: transparent;
        }

        .trend-type-btn {
            border-radius: 999px;
            border: 1px solid var(--lp-border);
            background: color-mix(in srgb, var(--lp-bg-elev) 92%, transparent);
            color: var(--lp-text);
            font-size: .75rem;
            font-weight: 700;
            padding: .34rem .7rem;
        }

        .badge-soft {
            font-size: .68rem;
            font-weight: 700;
            border-radius: 999px;
            padding: .2rem .45rem;
            border: 1px solid transparent;
        }

        .b-blue { color: #1458b3; background: #e9f2ff; border-color: #cfe2ff; }
        .b-green { color: #0f7e4f; background: #e8fbf1; border-color: #c4f2da; }
        .b-orange { color: #ad5b00; background: #fff2e1; border-color: #ffdcb2; }
        .b-red { color: #a12626; background: #feecec; border-color: #f8c9c9; }
        .b-gray { color: #4e5d6c; background: #edf1f6; border-color: #d8e1ea; }

        .timeline {
            display: grid;
            gap: .65rem;
        }

        .timeline-item {
            padding: .6rem .7rem;
            border-radius: 12px;
            border: 1px solid var(--lp-border);
            background: color-mix(in srgb, var(--lp-bg-elev) 90%, transparent);
        }

        .timeline-item .top {
            display: flex;
            justify-content: space-between;
            gap: .5rem;
        }

        .timeline-item .doc {
            font-size: .79rem;
            font-weight: 700;
        }

        .timeline-item .date {
            font-size: .68rem;
            color: var(--lp-muted);
            white-space: nowrap;
        }

        .timeline-item .meta {
            margin-top: .2rem;
            font-size: .72rem;
            color: var(--lp-muted);
        }

        .activity-tools {
            display: flex;
            flex-wrap: wrap;
            gap: .55rem;
            margin-bottom: .75rem;
        }

        .activity-search {
            flex: 1 1 200px;
            border-radius: 11px;
            border: 1px solid var(--lp-border);
            background: color-mix(in srgb, var(--lp-bg-elev) 95%, transparent);
            color: var(--lp-text);
            font-size: .79rem;
            padding: .5rem .65rem;
        }

        .activity-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: .42rem;
        }

        .activity-tab {
            border: 1px solid var(--lp-border);
            background: color-mix(in srgb, var(--lp-bg-elev) 92%, transparent);
            border-radius: 999px;
            font-size: .72rem;
            font-weight: 700;
            padding: .34rem .66rem;
            color: var(--lp-muted);
        }

        .activity-tab.active {
            color: #fff;
            background: linear-gradient(120deg, var(--lp-primary), #13ab98);
            border-color: transparent;
        }

        .activity-list {
            display: grid;
            gap: .6rem;
        }

        .promo {
            border-radius: var(--lp-radius-lg);
            padding: 1.18rem;
            color: #ecf6ff;
            background:
                radial-gradient(320px 140px at 0% 0%, rgba(255, 255, 255, 0.16), transparent 70%),
                linear-gradient(120deg, #0a6f63, #0f3f63);
            min-height: 100%;
        }

        .promo h3 {
            margin: 0 0 .45rem;
            font-family: 'Sora', sans-serif;
            font-size: 1.14rem;
            font-weight: 700;
        }

        .promo p {
            margin: 0 0 .8rem;
            font-size: .84rem;
            color: rgba(236, 246, 255, .88);
        }

        .promo ul {
            margin: 0 0 .95rem;
            padding: 0;
            list-style: none;
            display: grid;
            gap: .46rem;
        }

        .promo li {
            font-size: .78rem;
            display: flex;
            align-items: center;
            gap: .42rem;
        }

        .promo li i {
            color: #9ef6ea;
        }

        .quote-grid {
            display: grid;
            gap: .7rem;
        }

        .quote {
            border: 1px solid color-mix(in srgb, var(--lp-accent) 28%, transparent);
            background: linear-gradient(180deg, color-mix(in srgb, var(--lp-accent-soft) 70%, transparent), color-mix(in srgb, var(--lp-bg-elev) 90%, transparent));
            border-radius: 14px;
            padding: .75rem .85rem;
        }

        .quote .text {
            font-size: .8rem;
            color: var(--lp-text);
            margin: 0 0 .44rem;
        }

        .quote .who {
            font-size: .72rem;
            color: var(--lp-muted);
            font-weight: 700;
        }

        .reveal {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity .56s ease, transform .56s ease;
        }

        .reveal.in {
            opacity: 1;
            transform: translateY(0);
        }

        .lp-footer {
            position: relative;
            z-index: 1;
            margin-top: 1.35rem;
            padding: .55rem 0 1.5rem;
            font-size: .78rem;
            color: var(--lp-muted);
        }

        @media (min-width: 768px) {
            .kpi { grid-column: span 4; }
            .lp-col-6 { grid-column: span 6; }
        }

        @media (min-width: 992px) {
            .kpi { grid-column: span 3; }
            .lp-col-8 { grid-column: span 8; }
            .lp-col-4 { grid-column: span 4; }
        }

        @media (prefers-reduced-motion: reduce) {
            .reveal,
            .orb,
            .btn-main,
            .btn-ghost,
            .btn-login,
            .btn-theme {
                transition: none !important;
                animation: none !important;
                transform: none !important;
            }
        }
    </style>
</head>
<body>
<div class="orb a" aria-hidden="true"></div>
<div class="orb b" aria-hidden="true"></div>

<nav class="lp-nav">
    <div class="container py-2 d-flex justify-content-between align-items-center gap-2">
        <a class="lp-brand" href="{{ route('landing') }}">COCMS</a>
        <div class="d-flex align-items-center gap-2 flex-wrap justify-content-end">
            <span class="lp-chip d-none d-md-inline">Public Operational Intelligence</span>
            <button id="themeToggle" type="button" class="btn btn-theme" aria-label="Toggle theme">
                <i class="bi bi-moon-stars"></i>
            </button>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-main">
                    <i class="bi bi-speedometer2 me-1"></i> Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-login">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </a>
            @endauth
        </div>
    </div>
</nav>

<main class="container hero">
    <section class="reveal" data-reveal>
        <h1 class="headline">{{ $headline }}</h1>
        <p class="subline">Ringkasan publik yang berfokus pada kesehatan master barang ATK dan MATPROM, mulai dari komposisi jenis, tren penambahan data, sampai prioritas restok untuk briefing operasional harian.</p>
        <div class="stat-badges">
            <span class="stat-badge">ATK bulan ini: {{ number_format($atkCurrentMonth) }}</span>
            <span class="stat-badge">MATPROM bulan ini: {{ number_format($matpromCurrentMonth) }}</span>
            <span class="stat-badge">Growth ATK: {{ $atkGrowth >= 0 ? '+' : '' }}{{ number_format($atkGrowth, 1) }}%</span>
            <span class="stat-badge">Growth MATPROM: {{ $matpromGrowth >= 0 ? '+' : '' }}{{ number_format($matpromGrowth, 1) }}%</span>
            <span class="stat-badge">Kategori ATK: {{ number_format($atkKategori) }}</span>
            <span class="stat-badge">Kategori MATPROM: {{ number_format($matpromKategori) }}</span>
        </div>
    </section>

    <section class="kpi-grid reveal" data-reveal>
        <article class="kpi">
            <div class="label">Barang Aktif ATK</div>
            <div class="value"><span class="counter" data-target="{{ $totalAtkBarang }}">0</span></div>
            <div class="meta">Master jenis ATK</div>
        </article>
        <article class="kpi">
            <div class="label">Barang Aktif MATPROM</div>
            <div class="value"><span class="counter" data-target="{{ $totalMatpromBarang }}">0</span></div>
            <div class="meta">Master material promosi</div>
        </article>
        <article class="kpi">
            <div class="label">Total Master Barang</div>
            <div class="value"><span class="counter" data-target="{{ $totalBarang }}">0</span></div>
            <div class="meta">ATK + MATPROM aktif</div>
        </article>
        <article class="kpi">
            <div class="label">Total Stok Master</div>
            <div class="value"><span class="counter" data-target="{{ $totalMasterStock }}">0</span></div>
            <div class="meta">Unit stok tersimpan</div>
        </article>
        <article class="kpi">
            <div class="label">Stok ATK</div>
            <div class="value"><span class="counter" data-target="{{ $atkStock }}">0</span></div>
            <div class="meta">Akumulasi seluruh barang ATK</div>
        </article>
        <article class="kpi">
            <div class="label">Stok Rendah</div>
            <div class="value" style="color: {{ $lowStockCount > 0 ? '#bc4a00' : 'var(--lp-primary-dark)' }};"><span class="counter" data-target="{{ $lowStockCount }}">0</span></div>
            <div class="meta">Butuh perhatian</div>
        </article>
        <article class="kpi">
            <div class="label">Growth ATK</div>
            <div class="value" style="color: {{ $atkGrowth < 0 ? '#be2f2f' : 'var(--lp-primary-dark)' }};">{{ $atkGrowth >= 0 ? '+' : '' }}{{ number_format($atkGrowth, 1) }}%</div>
            <div class="meta">Vs bulan lalu</div>
        </article>
        <article class="kpi">
            <div class="label">Growth MATPROM</div>
            <div class="value" style="color: {{ $matpromGrowth < 0 ? '#be2f2f' : 'var(--lp-primary-dark)' }};">{{ $matpromGrowth >= 0 ? '+' : '' }}{{ number_format($matpromGrowth, 1) }}%</div>
            <div class="meta">Vs bulan lalu</div>
        </article>
    </section>

    <section class="detail-grid reveal" data-reveal>
        <div class="lp-col-8 card-block">
            <header class="block-head">
                <h2 class="block-title"><i class="bi bi-activity me-2"></i>Tren Pertumbuhan Master 6 Bulan</h2>
                <div class="chart-toolbar">
                    <button type="button" class="chip-btn active" data-range="6">6 Bulan</button>
                    <button type="button" class="chip-btn" data-range="3">3 Bulan</button>
                    <button id="trendTypeToggle" type="button" class="trend-type-btn">Mode: Line</button>
                </div>
            </header>
            <div class="block-body">
                <canvas id="trendDocsChart" height="102"></canvas>
            </div>
        </div>

        <div class="lp-col-4 card-block">
            <header class="block-head">
                <h2 class="block-title"><i class="bi bi-pie-chart me-2"></i>Komposisi Master ATK & MATPROM</h2>
                <span class="block-sub">Barang dan kategori aktif</span>
            </header>
            <div class="block-body">
                <canvas id="statusFocusChart" height="180"></canvas>
            </div>
        </div>
    </section>

    <section class="detail-grid reveal" data-reveal>
        <div class="lp-col-12 card-block">
            <header class="block-head">
                <h2 class="block-title"><i class="bi bi-clipboard-data me-2"></i>Cek Stok Barang ATK & MATPROM</h2>
                <span class="block-sub">Ringkasan stok aktif prioritas pemantauan</span>
            </header>
            <div class="block-body">
                <div class="table-wrap">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Jenis</th>
                                <th>Kategori</th>
                                <th class="text-end">Stok</th>
                                <th class="text-end">Minimal</th>
                                <th class="text-end">Selisih</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stockCheckItems as $item)
                                @php
                                    $isLow = $item->stok <= $item->minimal_stok;
                                    $selisih = $item->stok - $item->minimal_stok;
                                @endphp
                                <tr>
                                    <td><strong>{{ $item->kode_barang }}</strong></td>
                                    <td>{{ $item->nama_barang }}</td>
                                    <td>
                                        @if($item->jenis === 'atk')
                                            <span class="jenis-chip jenis-atk">ATK</span>
                                        @else
                                            <span class="jenis-chip jenis-mp">MATPROM</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->kategori?->nama_kategori ?? '-' }}</td>
                                    <td class="text-end"><strong>{{ number_format($item->stok) }}</strong></td>
                                    <td class="text-end">{{ number_format($item->minimal_stok) }}</td>
                                    <td class="text-end" style="color: {{ $selisih < 0 ? '#a12626' : '#0f7e4f' }}; font-weight: 700;">
                                        {{ $selisih > 0 ? '+' : '' }}{{ number_format($selisih) }}
                                    </td>
                                    <td>
                                        @if($isLow)
                                            <span class="badge-soft b-red">Perlu Restok</span>
                                        @else
                                            <span class="badge-soft b-green">Aman</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">Belum ada data stok barang.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <section class="insight-grid reveal" data-reveal>
        <div class="lp-col-6 card-block">
            <header class="block-head">
                <h2 class="block-title"><i class="bi bi-diagram-3 me-2"></i>Distribusi Kondisi Stok Master</h2>
                <span class="block-sub">Normal vs stok rendah per jenis</span>
            </header>
            <div class="block-body">
                <canvas id="statusDetailedChart" height="220"></canvas>
            </div>
        </div>

        <div class="lp-col-6 card-block">
            <header class="block-head">
                <h2 class="block-title"><i class="bi bi-tags me-2"></i>Performa Kategori Master Barang</h2>
                <span class="block-sub">Top 6 kategori berdasarkan jumlah barang</span>
            </header>
            <div class="block-body">
                <div class="table-wrap">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th>Jenis</th>
                                <th class="text-end">Total Barang</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categoryPerformance as $category)
                                <tr>
                                    <td>{{ $category->nama_kategori }}</td>
                                    <td>{{ $category->jenis === 'atk' ? 'ATK' : 'MATPROM' }}</td>
                                    <td class="text-end"><strong>{{ number_format($category->total) }}</strong></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Belum ada data kategori.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <section class="insight-grid reveal" data-reveal>
        <div class="lp-col-6 card-block">
            <header class="block-head">
                <h2 class="block-title"><i class="bi bi-stars me-2"></i>Barang Unggulan Master</h2>
                <span class="block-sub">Top stok aktif ATK dan MATPROM</span>
            </header>
            <div class="block-body">
                <ul class="list-clean">
                    @forelse($topMasterItems as $item)
                        <li class="mini-item">
                            <div>
                                <div class="name">{{ $item->nama_barang }}</div>
                                <div class="sub">{{ $item->jenis === 'atk' ? 'ATK' : 'MATPROM' }} • Min {{ number_format($item->minimal_stok) }}</div>
                            </div>
                            <div class="num">{{ number_format($item->stok) }}</div>
                        </li>
                    @empty
                        <li class="mini-item"><span class="name">Belum ada data master barang.</span></li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="lp-col-6 card-block">
            <header class="block-head">
                <h2 class="block-title"><i class="bi bi-exclamation-triangle me-2"></i>Barang Prioritas Restok</h2>
                <span class="block-sub">Stok di bawah minimal</span>
            </header>
            <div class="block-body">
                <ul class="list-clean">
                    @forelse($lowStockItems as $item)
                        <li class="mini-item">
                            <div>
                                <div class="name">{{ $item->nama_barang }}</div>
                                <div class="sub">{{ $item->kode_barang }} • Min {{ number_format($item->minimal_stok) }}</div>
                            </div>
                            <div class="num">{{ number_format($item->stok) }}</div>
                        </li>
                    @empty
                        <li class="mini-item"><span class="name">Tidak ada stok kritis.</span></li>
                    @endforelse
                </ul>
            </div>
        </div>
    </section>

    <section class="extra-grid reveal" data-reveal>
        <div class="lp-col-12 card-block">
            <header class="block-head">
                <h2 class="block-title"><i class="bi bi-clock-history me-2"></i>Aktivitas Dokumen Terbaru</h2>
                <span class="block-sub">SP • SJ • SPB</span>
            </header>
            <div class="block-body">
                <div class="activity-tools">
                    <input id="activitySearch" type="text" class="activity-search" placeholder="Cari nomor dokumen / cabang / status...">
                    <div class="activity-tabs">
                        <button class="activity-tab active" data-tab="all" type="button">Semua</button>
                        <button class="activity-tab" data-tab="sp" type="button">SP ({{ $recentSP->count() }})</button>
                        <button class="activity-tab" data-tab="sj" type="button">SJ ({{ $recentSJ->count() }})</button>
                        <button class="activity-tab" data-tab="spb" type="button">SPB ({{ $recentSPB->count() }})</button>
                    </div>
                </div>
                <div id="activityList" class="activity-list"></div>
            </div>
        </div>
    </section>

    <footer class="lp-footer reveal" data-reveal>
        <div class="d-flex flex-column flex-md-row justify-content-between gap-1">
            <span>&copy; {{ date('Y') }} COCMS - Public Operational Insight Landing.</span>
            <span>Designed for fast overview on desktop and mobile.</span>
        </div>
    </footer>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@php
    $recentSPJs = $recentSP->map(function ($sp) {
        return [
            'doc' => $sp->nomor_sp,
            'type' => 'sp',
            'badge' => 'SP',
            'badgeClass' => 'b-blue',
            'status' => $sp->status,
            'branch' => $sp->cabang?->nama_cabang ?? '-',
            'date' => optional($sp->created_at)->format('d M Y H:i'),
        ];
    })->values();

    $recentSJJs = $recentSJ->map(function ($sj) {
        return [
            'doc' => $sj->nomor_sj,
            'type' => 'sj',
            'badge' => 'SJ',
            'badgeClass' => 'b-green',
            'status' => $sj->status,
            'branch' => $sj->cabang?->nama_cabang ?? '-',
            'date' => optional($sj->created_at)->format('d M Y H:i'),
        ];
    })->values();

    $recentSPBJs = $recentSPB->map(function ($spb) {
        return [
            'doc' => $spb->nomor_spb,
            'type' => 'spb',
            'badge' => 'SPB',
            'badgeClass' => 'b-orange',
            'status' => $spb->status,
            'branch' => '-',
            'date' => optional($spb->created_at)->format('d M Y H:i'),
        ];
    })->values();
@endphp
<script>
(function () {
    const html = document.documentElement;
    const toggle = document.getElementById('themeToggle');
    const key = 'cocms-theme';

    const applyTheme = (theme) => {
        html.setAttribute('data-theme', theme);
        if (toggle) {
            const icon = toggle.querySelector('i');
            if (icon) {
                icon.className = theme === 'dark' ? 'bi bi-brightness-high' : 'bi bi-moon-stars';
            }
        }
    };

    const saved = localStorage.getItem(key);
    applyTheme(saved === 'dark' ? 'dark' : 'light');

    if (toggle) {
        toggle.addEventListener('click', () => {
            const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            localStorage.setItem(key, next);
            applyTheme(next);
        });
    }
})();

(function () {
    const revealItems = document.querySelectorAll('[data-reveal]');
    if (!revealItems.length) {
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.14,
        rootMargin: '0px 0px -28px 0px'
    });

    revealItems.forEach((item) => observer.observe(item));
})();

(function () {
    const counters = document.querySelectorAll('.counter[data-target]');
    if (!counters.length) {
        return;
    }

    const runCounter = (node) => {
        const target = Number(node.dataset.target || 0);
        const duration = 950;
        const start = performance.now();

        const update = (time) => {
            const t = Math.min((time - start) / duration, 1);
            const eased = 1 - Math.pow(1 - t, 3);
            node.textContent = Math.round(target * eased).toLocaleString('id-ID');
            if (t < 1) {
                requestAnimationFrame(update);
            }
        };

        requestAnimationFrame(update);
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting && !entry.target.dataset.done) {
                entry.target.dataset.done = '1';
                runCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: .4 });

    counters.forEach((counter) => observer.observe(counter));
})();

(function () {
    const orbA = document.querySelector('.orb.a');
    const orbB = document.querySelector('.orb.b');
    if (!orbA || !orbB || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    window.addEventListener('mousemove', (event) => {
        const xr = (event.clientX / window.innerWidth) - 0.5;
        const yr = (event.clientY / window.innerHeight) - 0.5;
        orbA.style.transform = `translate(${xr * 16}px, ${yr * 12}px)`;
        orbB.style.transform = `translate(${xr * -14}px, ${yr * -10}px)`;
    });

    window.addEventListener('scroll', () => {
        const y = Math.min(window.scrollY / 700, 1);
        orbA.style.transform = `translate(${y * 6}px, ${y * 15}px)`;
        orbB.style.transform = `translate(${y * -7}px, ${y * -20}px)`;
    }, { passive: true });
})();

(function () {
    if (typeof Chart === 'undefined') {
        return;
    }

    Chart.defaults.font.family = 'Plus Jakarta Sans, Segoe UI, sans-serif';
    Chart.defaults.color = '#667789';

    const labels = @json($chartLabels);
    const atkTrend = @json($atkTrend);
    const matpromTrend = @json($matpromTrend);
    const totalTrend = @json($totalTrend);
    const statusFocus = @json($statusFocus);
    const statusDetailed = @json($statusDetailed);
    const recentSP = @json($recentSPJs);
    const recentSJ = @json($recentSJJs);
    const recentSPB = @json($recentSPBJs);

    const trendState = {
        labels,
        atkTrend,
        matpromTrend,
        totalTrend,
        range: 6,
        type: 'line',
    };

    const getSliced = () => {
        const length = trendState.range === 3 ? 3 : 6;
        return {
            labels: trendState.labels.slice(-length),
            atkTrend: trendState.atkTrend.slice(-length),
            matpromTrend: trendState.matpromTrend.slice(-length),
            totalTrend: trendState.totalTrend.slice(-length),
        };
    };

    const trendCtx = document.getElementById('trendDocsChart');
    let trendChart = null;

    const renderTrend = () => {
        if (!trendCtx) {
            return;
        }

        const sliced = getSliced();

        if (trendChart) {
            trendChart.destroy();
        }

        trendChart = new Chart(trendCtx.getContext('2d'), {
            type: trendState.type,
            data: {
                labels: sliced.labels,
                datasets: [
                    {
                        label: 'ATK',
                        data: sliced.atkTrend,
                        borderColor: '#0e8f7f',
                        backgroundColor: 'rgba(14, 143, 127, 0.14)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.35,
                        pointRadius: 2
                    },
                    {
                        label: 'MATPROM',
                        data: sliced.matpromTrend,
                        borderColor: '#f28c22',
                        backgroundColor: 'rgba(242, 140, 34, 0.13)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.35,
                        pointRadius: 2
                    },
                    {
                        label: 'TOTAL MASTER',
                        data: sliced.totalTrend,
                        borderColor: '#4f7dc5',
                        backgroundColor: 'rgba(79, 125, 197, 0.12)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.35,
                        pointRadius: 2
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            boxWidth: 10,
                            padding: 12
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: 'rgba(92, 113, 131, 0.18)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    };

    if (trendCtx) {
        renderTrend();

        document.querySelectorAll('[data-range]').forEach((button) => {
            button.addEventListener('click', () => {
                const range = Number(button.dataset.range || 6);
                trendState.range = range;
                document.querySelectorAll('[data-range]').forEach((b) => b.classList.toggle('active', b === button));
                renderTrend();
            });
        });

        const trendTypeToggle = document.getElementById('trendTypeToggle');
        if (trendTypeToggle) {
            trendTypeToggle.addEventListener('click', () => {
                trendState.type = trendState.type === 'line' ? 'bar' : 'line';
                trendTypeToggle.textContent = `Mode: ${trendState.type === 'line' ? 'Line' : 'Bar'}`;
                renderTrend();
            });
        }
    }

    const focusCtx = document.getElementById('statusFocusChart');
    if (focusCtx) {
        new Chart(focusCtx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: Object.keys(statusFocus),
                datasets: [{
                    data: Object.values(statusFocus),
                    backgroundColor: ['#118a7b', '#1fae9b', '#f6ad55', '#f28c22', '#d0593f'],
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            boxWidth: 9,
                            padding: 10
                        }
                    }
                },
                cutout: '64%'
            }
        });
    }

    const detailCtx = document.getElementById('statusDetailedChart');
    if (detailCtx) {
        new Chart(detailCtx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: Object.keys(statusDetailed),
                datasets: [{
                    label: 'Jumlah Barang',
                    data: Object.values(statusDetailed),
                    backgroundColor: ['#9ca3af', '#38bdf8', '#60a5fa', '#818cf8', '#34d399', '#2dd4bf', '#22c55e', '#fb7185'],
                    borderRadius: 6,
                    maxBarThickness: 34
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: 'rgba(92, 113, 131, 0.18)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    const allActivities = [...recentSP, ...recentSJ, ...recentSPB];
    let activeTab = 'all';

    const activityList = document.getElementById('activityList');
    const activitySearch = document.getElementById('activitySearch');
    const activityTabs = Array.from(document.querySelectorAll('.activity-tab'));

    const renderActivities = () => {
        if (!activityList) {
            return;
        }

        const keyword = (activitySearch?.value || '').trim().toLowerCase();

        const filtered = allActivities.filter((item) => {
            const passTab = activeTab === 'all' ? true : item.type === activeTab;
            if (!passTab) {
                return false;
            }
            if (!keyword) {
                return true;
            }
            return [item.doc, item.status, item.branch, item.badge].join(' ').toLowerCase().includes(keyword);
        });

        if (!filtered.length) {
            activityList.innerHTML = '<article class="timeline-item"><div class="meta">Tidak ada aktivitas yang cocok.</div></article>';
            return;
        }

        activityList.innerHTML = filtered.map((item) => `
            <article class="timeline-item">
                <div class="top">
                    <div class="doc">${item.doc}</div>
                    <span class="badge-soft ${item.badgeClass}">${item.badge}</span>
                </div>
                <div class="meta">${item.branch} • ${item.date} • ${item.status}</div>
            </article>
        `).join('');
    };

    activityTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            activeTab = tab.dataset.tab || 'all';
            activityTabs.forEach((item) => item.classList.toggle('active', item === tab));
            renderActivities();
        });
    });

    if (activitySearch) {
        activitySearch.addEventListener('input', renderActivities);
    }

    renderActivities();
})();
</script>
</body>
</html>
