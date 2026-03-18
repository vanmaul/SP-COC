@extends('layouts.app')

@section('title', 'Peta Cabang')

@section('content')
<div class="container-fluid">
    @php
        $backRoute = auth()->user()->hasRole('super_admin') ? route('cabang.index') : route('dashboard');
    @endphp
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-geo-alt"></i> Peta Cabang</h2>
        <a href="{{ $backRoute }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Cabang
        </a>
    </div>

    @if(empty($mapboxToken) || $mapboxToken === 'ISI_TOKEN_MAPBOX_DI_SINI')
        <div class="alert alert-warning mb-3">
            Token Mapbox belum valid. Peta ditampilkan dengan fallback OpenStreetMap. Isi <strong>MAPBOX_PUBLIC_TOKEN</strong> di file <strong>.env</strong> untuk mengaktifkan Mapbox.
        </div>
    @endif

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="mb-0">Daftar Cabang</h5>
                        <span class="badge bg-primary">{{ $cabangs->count() }}</span>
                    </div>

                    <input type="text" id="branchSearch" class="form-control mb-3" placeholder="Cari nama / kode / kota...">

                    <div id="branchList" class="branch-list flex-grow-1">
                        @forelse($cabangs as $cabang)
                            <button
                                type="button"
                                class="branch-item"
                                data-id="{{ $cabang->id }}"
                                data-lat="{{ $cabang->latitude }}"
                                data-lng="{{ $cabang->longitude }}"
                            >
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="fw-semibold">{{ $cabang->nama_cabang }}</div>
                                        <div class="text-muted small">{{ $cabang->kode_cabang }}</div>
                                    </div>
                                    <span class="badge bg-{{ $cabang->is_active ? 'success' : 'secondary' }}">{{ $cabang->is_active ? 'Aktif' : 'Tidak Aktif' }}</span>
                                </div>
                                <div class="small text-muted mt-2">{{ $cabang->kota ?: '-' }}, {{ $cabang->provinsi ?: '-' }}</div>
                                <div class="small mt-1 {{ $cabang->latitude && $cabang->longitude ? 'text-success' : 'text-danger' }}">
                                    {{ $cabang->latitude && $cabang->longitude ? 'Koordinat tersedia' : 'Koordinat belum diisi' }}
                                </div>
                            </button>
                        @empty
                            <div class="text-muted">Belum ada data cabang.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <div id="cabangMap" class="cabang-map"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .cabang-map {
        height: min(70vh, 680px);
        width: 100%;
        border-radius: 0.5rem;
        overflow: hidden;
        background: linear-gradient(135deg, #f7fafc, #e9f5f2);
    }

    .branch-list {
        max-height: min(64vh, 620px);
        overflow: auto;
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
    }

    .branch-item {
        width: 100%;
        text-align: left;
        border: 1px solid #e9ecef;
        border-radius: 0.6rem;
        background: #fff;
        padding: 0.75rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    .branch-item:hover {
        border-color: #0d6efd;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(13, 110, 253, 0.14);
    }

    .branch-item.active {
        border-color: #198754;
        box-shadow: 0 8px 18px rgba(25, 135, 84, 0.2);
    }
</style>

<script>
(function () {
    const mapElement = document.getElementById('cabangMap');
    if (!mapElement) {
        return;
    }

    const mapboxToken = @json($mapboxToken);
    const cabangs = @json($cabangs);
    const defaultCenter = @json($defaultCenter);
    const defaultZoom = @json($defaultZoom);

    const searchInput = document.getElementById('branchSearch');
    const branchList = document.getElementById('branchList');
    const branchButtons = Array.from(document.querySelectorAll('.branch-item'));

    const initFallbackMessage = () => {
        mapElement.innerHTML = '<div class="d-flex align-items-center justify-content-center h-100 text-muted">Peta tidak dapat dimuat.</div>';
    };

    const hasUsableMapboxToken = typeof mapboxToken === 'string'
        && mapboxToken.trim() !== ''
        && mapboxToken !== 'ISI_TOKEN_MAPBOX_DI_SINI'
        && mapboxToken.startsWith('pk.');

    const loadLeafletAssets = () => {
        const cssId = 'leaflet-css';
        if (!document.getElementById(cssId)) {
            const css = document.createElement('link');
            css.id = cssId;
            css.rel = 'stylesheet';
            css.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
            document.head.appendChild(css);
        }

        if (window.L) {
            return Promise.resolve();
        }

        return new Promise((resolve, reject) => {
            const script = document.createElement('script');
            script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
            script.async = true;
            script.onload = resolve;
            script.onerror = reject;
            document.body.appendChild(script);
        });
    };

    const initLeafletFallback = () => {
        loadLeafletAssets()
            .then(() => {
                const map = L.map('cabangMap').setView([defaultCenter[0], defaultCenter[1]], defaultZoom);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                const bounds = [];
                const markers = new Map();

                cabangs.forEach((cabang) => {
                    const lat = Number(cabang.latitude);
                    const lng = Number(cabang.longitude);
                    if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
                        return;
                    }

                    const popupHtml = `
                        <div style="min-width: 220px;">
                            <div style="font-weight: 700; margin-bottom: 4px;">${cabang.nama_cabang}</div>
                            <div style="font-size: 12px; color: #6c757d; margin-bottom: 8px;">${cabang.kode_cabang}</div>
                            <div style="font-size: 13px; margin-bottom: 6px;">${cabang.alamat || '-'} </div>
                            <div style="font-size: 12px; color: #6c757d;">${cabang.kota || '-'}, ${cabang.provinsi || '-'}</div>
                            <div style="font-size: 12px; color: #6c757d;">${cabang.telepon || '-'}</div>
                        </div>
                    `;

                    const marker = L.marker([lat, lng]).addTo(map).bindPopup(popupHtml);
                    markers.set(String(cabang.id), marker);
                    bounds.push([lat, lng]);
                });

                if (bounds.length > 0) {
                    map.fitBounds(bounds, { padding: [40, 40] });
                }

                branchButtons.forEach((button) => {
                    button.addEventListener('click', () => {
                        const id = button.dataset.id;
                        const marker = markers.get(String(id));
                        const lat = Number(button.dataset.lat);
                        const lng = Number(button.dataset.lng);

                        activateBranchCard(id);

                        if (marker && Number.isFinite(lat) && Number.isFinite(lng)) {
                            map.setView([lat, lng], 13, { animate: true });
                            marker.openPopup();
                        }
                    });
                });

                if (searchInput && branchList) {
                    searchInput.addEventListener('input', (event) => {
                        const keyword = (event.target.value || '').trim().toLowerCase();
                        const items = Array.from(branchList.querySelectorAll('.branch-item'));

                        items.forEach((item) => {
                            const text = item.innerText.toLowerCase();
                            item.style.display = text.includes(keyword) ? '' : 'none';
                        });
                    });
                }
            })
            .catch(() => {
                initFallbackMessage();
            });
    };

    const loadMapboxAssets = () => {
        const cssId = 'mapbox-gl-css';
        if (!document.getElementById(cssId)) {
            const css = document.createElement('link');
            css.id = cssId;
            css.rel = 'stylesheet';
            css.href = 'https://api.mapbox.com/mapbox-gl-js/v3.5.2/mapbox-gl.css';
            document.head.appendChild(css);
        }

        if (window.mapboxgl) {
            return Promise.resolve();
        }

        return new Promise((resolve, reject) => {
            const script = document.createElement('script');
            script.src = 'https://api.mapbox.com/mapbox-gl-js/v3.5.2/mapbox-gl.js';
            script.async = true;
            script.onload = resolve;
            script.onerror = reject;
            document.body.appendChild(script);
        });
    };

    const activateBranchCard = (id) => {
        branchButtons.forEach((button) => {
            button.classList.toggle('active', String(button.dataset.id) === String(id));
        });
    };

    if (!hasUsableMapboxToken) {
        initLeafletFallback();
        return;
    }

    loadMapboxAssets()
        .then(() => {
            mapboxgl.accessToken = mapboxToken;

            const map = new mapboxgl.Map({
                container: 'cabangMap',
                style: 'mapbox://styles/mapbox/streets-v12',
                center: [defaultCenter[1], defaultCenter[0]],
                zoom: defaultZoom,
            });

            map.addControl(new mapboxgl.NavigationControl(), 'top-right');

            const bounds = new mapboxgl.LngLatBounds();
            const markers = new Map();

            cabangs.forEach((cabang) => {
                const hasCoords = Number.isFinite(Number(cabang.latitude)) && Number.isFinite(Number(cabang.longitude));
                if (!hasCoords) {
                    return;
                }

                const popupHtml = `
                    <div style="min-width: 220px;">
                        <div style="font-weight: 700; margin-bottom: 4px;">${cabang.nama_cabang}</div>
                        <div style="font-size: 12px; color: #6c757d; margin-bottom: 8px;">${cabang.kode_cabang}</div>
                        <div style="font-size: 13px; margin-bottom: 6px;">${cabang.alamat || '-'} </div>
                        <div style="font-size: 12px; color: #6c757d;">${cabang.kota || '-'}, ${cabang.provinsi || '-'}</div>
                        <div style="font-size: 12px; color: #6c757d;">${cabang.telepon || '-'}</div>
                    </div>
                `;

                const marker = new mapboxgl.Marker({ color: cabang.is_active ? '#198754' : '#6c757d' })
                    .setLngLat([Number(cabang.longitude), Number(cabang.latitude)])
                    .setPopup(new mapboxgl.Popup({ offset: 20 }).setHTML(popupHtml))
                    .addTo(map);

                markers.set(String(cabang.id), marker);
                bounds.extend([Number(cabang.longitude), Number(cabang.latitude)]);
            });

            if (!bounds.isEmpty()) {
                map.fitBounds(bounds, { padding: 60, maxZoom: 11 });
            }

            branchButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    const id = button.dataset.id;
                    const marker = markers.get(String(id));
                    const lat = Number(button.dataset.lat);
                    const lng = Number(button.dataset.lng);

                    activateBranchCard(id);

                    if (marker && Number.isFinite(lat) && Number.isFinite(lng)) {
                        map.flyTo({ center: [lng, lat], zoom: 13, essential: true });
                        marker.togglePopup();
                    }
                });
            });

            if (searchInput && branchList) {
                searchInput.addEventListener('input', (event) => {
                    const keyword = (event.target.value || '').trim().toLowerCase();
                    const items = Array.from(branchList.querySelectorAll('.branch-item'));

                    items.forEach((item) => {
                        const text = item.innerText.toLowerCase();
                        item.style.display = text.includes(keyword) ? '' : 'none';
                    });
                });
            }
        })
        .catch(() => {
            initLeafletFallback();
        });
})();
</script>
@endsection
