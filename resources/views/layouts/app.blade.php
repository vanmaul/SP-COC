<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'COCMS') }} - @yield('title', 'Dashboard')</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/bootstrap.js'])
    <link rel="stylesheet" href="{{ asset('css/app-shell.css') }}">
    @stack('styles')
</head>
<body>
<div class="app-shell flex min-h-screen flex-col">
    <nav class="app-topbar sticky top-0 z-40">
        <div class="flex items-center justify-between gap-3 px-3 py-3 lg:px-4">
            <div class="flex items-center gap-2">
                <button id="sidebarOpenBtn" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-300 text-slate-600 lg:hidden" type="button" aria-controls="appSidebar" aria-expanded="false">
                    <i class="bi bi-list"></i>
                </button>
                <a class="app-brand text-lg" href="{{ route('dashboard') }}">COCMS</a>
            </div>

            <div class="ml-auto flex items-center gap-2">
                <div>
                    @include('components.notifications', [
                        'notifications' => auth()->user()->notifications()->latest()->limit(5)->get(),
                        'unreadCount' => auth()->user()->unreadNotifications()->count()
                    ])
                </div>

                <details class="relative">
                    <summary class="flex cursor-pointer list-none items-center gap-2 rounded-lg border border-slate-200 bg-white px-2 py-1.5">
                        <span class="profile-avatar">
                            @if(auth()->user()->profile_photo_url)
                                <img src="{{ auth()->user()->profile_photo_url }}" alt="Avatar" class="profile-avatar-image">
                            @else
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            @endif
                        </span>
                        <span class="hidden text-left md:inline">
                            <span class="block text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</span>
                            <span class="block text-xs text-slate-500">{{ auth()->user()->roles->first()?->display_name ?? '-' }}</span>
                        </span>
                    </summary>
                    <div class="absolute right-0 z-50 mt-2 w-52 rounded-xl border border-slate-200 bg-white p-1 shadow-lg">
                        <a class="block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-50" href="{{ route('profile.edit') }}">
                            <i class="bi bi-person mr-2"></i>Profile
                        </a>
                        <div class="my-1 border-t border-slate-200"></div>
                        <div>
                            <form method="POST" action="{{ route('logout') }}" class="mb-0">
                                @csrf
                                <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50">
                                    <i class="bi bi-box-arrow-right mr-2"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </details>
            </div>
        </div>
    </nav>

    <div class="flex flex-1">
        <aside class="app-sidebar hidden lg:block" id="sidebar">
            <div class="app-sidebar-content p-3">
                @include('layouts.sidebar-menu', ['menuPrefix' => 'desktop'])
            </div>
        </aside>

        <div id="appSidebar" class="fixed inset-0 z-50 hidden lg:hidden">
            <div id="appSidebarBackdrop" class="absolute inset-0 bg-slate-900/40"></div>
            <div class="absolute inset-y-0 left-0 w-72 overflow-y-auto bg-blue-900 p-3 text-white shadow-2xl">
                <div class="mb-3 flex items-center justify-between border-b border-white/20 pb-2">
                    <h5 class="text-base font-semibold" id="appSidebarLabel">COCMS</h5>
                    <button id="sidebarCloseBtn" type="button" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-white/30 text-white" aria-label="Close">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <div>
                    @include('layouts.sidebar-menu', ['menuPrefix' => 'mobile'])
                </div>
            </div>
        </div>

        <main class="app-main flex-1">
            <div class="app-content" id="app-content-wrapper">
                <header class="app-page-header">
                    <h1 class="app-page-title">{{ trim($__env->yieldContent('page-title')) ?: $__env->yieldContent('title', 'Dashboard') }}</h1>
                    <p class="app-page-subtitle">Creative &amp; Operational Commercial Management System</p>
                </header>

                @if(session('impersonating_original_id'))
                <div class="mb-4 flex flex-col justify-between gap-3 rounded-xl border border-amber-300 bg-amber-50 p-4 text-amber-900 md:flex-row md:items-center" role="alert">
                    <div>
                        <strong>MODE REMOTE AKTIF</strong> - Anda sedang mengoperasikan akun: <strong>{{ auth()->user()->name }}</strong>
                        ({{ auth()->user()->roles->first()?->display_name ?? '-' }})
                    </div>
                    <form method="POST" action="{{ route('impersonate.stop') }}" class="mb-0">
                        @csrf
                        <button type="submit" class="rounded-lg bg-amber-500 px-3 py-2 text-sm font-semibold text-white">Kembali ke Super Admin</button>
                    </form>
                </div>
                @endif

                @if(session('success'))
                <div class="app-alert app-alert-success" role="alert">
                    {{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="app-alert app-alert-danger" role="alert">
                    {{ session('error') }}
                </div>
                @endif

                @yield('content')
            </div>

            <footer class="site-footer px-3 py-3 text-center lg:px-4 lg:text-left">
                &copy; {{ date('Y') }} <strong>COCMS</strong> - Creative &amp; Operational Commercial Management System. All rights reserved.
            </footer>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script src="{{ asset('skydash/js/ajax-system.js') }}"></script>

<script>
if (!(window.bootstrap && window.bootstrap.Collapse)) {
    document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(function(toggle) {
        toggle.addEventListener('click', function() {
            var targetSelector = toggle.getAttribute('data-bs-target');
            if (!targetSelector) return;
            var target = document.querySelector(targetSelector);
            if (!target) return;
            var isOpen = target.classList.contains('show');
            target.classList.toggle('show', !isOpen);
            toggle.setAttribute('aria-expanded', String(!isOpen));
            toggle.classList.toggle('is-open', !isOpen);
        });
    });
}

if (!(window.bootstrap && window.bootstrap.Modal)) {
    function getFallbackBackdrop() {
        return document.querySelector('.modal-backdrop.fallback-backdrop');
    }

    function closeFallbackModal(modalEl) {
        if (!modalEl) return;
        modalEl.classList.remove('show');
        modalEl.style.display = 'none';
        modalEl.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
        document.body.style.removeProperty('overflow');
        var backdrop = getFallbackBackdrop();
        if (backdrop) backdrop.remove();
    }

    function openFallbackModal(modalEl) {
        if (!modalEl) return;
        modalEl.style.display = 'block';
        modalEl.classList.add('show');
        modalEl.removeAttribute('aria-hidden');

        if (!getFallbackBackdrop()) {
            var backdrop = document.createElement('div');
            backdrop.className = 'modal-backdrop fade show fallback-backdrop';
            backdrop.addEventListener('click', function() {
                closeFallbackModal(modalEl);
            });
            document.body.appendChild(backdrop);
        }

        document.body.classList.add('modal-open');
        document.body.style.overflow = 'hidden';
    }

    document.addEventListener('click', function(e) {
        var openTrigger = e.target.closest('[data-bs-toggle="modal"]');
        if (openTrigger) {
            var targetSelector = openTrigger.getAttribute('data-bs-target');
            if (!targetSelector) return;
            var modalEl = document.querySelector(targetSelector);
            if (!modalEl) return;
            e.preventDefault();
            openFallbackModal(modalEl);
            return;
        }

        var dismissTrigger = e.target.closest('[data-bs-dismiss="modal"]');
        if (dismissTrigger) {
            var modalToClose = dismissTrigger.closest('.modal');
            if (!modalToClose) return;
            e.preventDefault();
            closeFallbackModal(modalToClose);
            return;
        }

        var clickedModal = e.target.classList && e.target.classList.contains('modal') ? e.target : null;
        if (clickedModal) {
            closeFallbackModal(clickedModal);
        }
    });
}

var sidebar = document.getElementById('appSidebar');
var openBtn = document.getElementById('sidebarOpenBtn');
var closeBtn = document.getElementById('sidebarCloseBtn');
var backdrop = document.getElementById('appSidebarBackdrop');

function syncTopbarHeight() {
    var topbar = document.querySelector('.app-topbar');
    if (!topbar) return;
    document.documentElement.style.setProperty('--app-topbar-height', topbar.offsetHeight + 'px');
}

syncTopbarHeight();
window.addEventListener('resize', syncTopbarHeight);
document.addEventListener('cocms:page-loaded', syncTopbarHeight);

if (openBtn && sidebar) {
    openBtn.addEventListener('click', function() {
        sidebar.classList.remove('hidden');
        openBtn.setAttribute('aria-expanded', 'true');
    });
}

function closeMobileSidebar() {
    if (!sidebar) return;
    sidebar.classList.add('hidden');
    if (openBtn) openBtn.setAttribute('aria-expanded', 'false');
}

if (closeBtn) closeBtn.addEventListener('click', closeMobileSidebar);
if (backdrop) backdrop.addEventListener('click', closeMobileSidebar);

setTimeout(function() {
    document.querySelectorAll('.app-alert').forEach(function(alertEl) {
        if (alertEl.classList.contains('alert-permanent')) {
            return;
        }
        alertEl.remove();
    });
}, 5000);
</script>

@stack('scripts')
</body>
</html>
