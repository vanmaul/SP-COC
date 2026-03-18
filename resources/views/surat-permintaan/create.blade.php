@extends('layouts.app')

@section('title', 'Buat Surat Permintaan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <h2 class="text-2xl font-bold tracking-tight text-slate-900"><i class="bi bi-plus-circle text-blue-600"></i> Buat Surat Permintaan Baru</h2>
        <a href="{{ route('surat-permintaan.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('surat-permintaan.store') }}" method="POST">
        @csrf
        
        <div class="rounded-2xl border border-blue-100 bg-white/90 shadow-sm">
            <div class="border-b border-blue-100 bg-blue-600 px-5 py-3 text-white">
                <h5 class="mb-0 text-sm font-semibold uppercase tracking-wide">Informasi Umum</h5>
            </div>
            <div class="p-5">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                    {{-- Cabang: wajib untuk Staff OC / user tanpa cabang default --}}
                    @if(!Auth::user()->cabang_id)
                    <div>
                        <label class="mb-1 block text-sm font-semibold text-slate-700">Cabang Tujuan {!! Auth::user()->isStaffOC() ? '<span class="text-slate-400 text-xs">(opsional)</span>' : '<span class="text-rose-600">*</span>' !!}</label>
                        <select name="cabang_id" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" {{ Auth::user()->isStaffOC() ? '' : 'required' }}>
                            <option value="">— Pilih Cabang —</option>
                            @foreach($cabangs as $c)
                                <option value="{{ $c->id }}" {{ old('cabang_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->nama_cabang }}
                                </option>
                            @endforeach
                        </select>
                        @error('cabang_id')<div class="mt-1 text-xs text-rose-600">{{ $message }}</div>@enderror
                    </div>
                    @else
                        <input type="hidden" name="cabang_id" value="{{ Auth::user()->cabang_id }}">
                    @endif

                    {{-- Nomor SP --}}
                    <div>
                        <label class="mb-1 block text-sm font-semibold text-slate-700">Nomor SP</label>
                        <div class="flex">
                            <span class="inline-flex items-center rounded-l-lg border border-r-0 border-slate-200 bg-slate-50 px-3 text-slate-500"><i class="bi bi-hash"></i></span>
                            <input type="text" name="nomor_sp"
                                   class="min-w-0 flex-1 border border-slate-200 px-3 py-2 text-sm font-mono text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                                   value="{{ old('nomor_sp', $nextNomorSP) }}"
                                   placeholder="{{ $nextNomorSP }}" required>
                            <button type="button" class="rounded-r-lg border border-l-0 border-slate-200 bg-white px-3 text-slate-600 hover:bg-slate-50" title="Reset ke nomor otomatis"
                                    onclick="this.previousElementSibling.value='{{ $nextNomorSP }}'">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </button>
                        </div>
                        @error('nomor_sp')<div class="mt-1 text-xs text-rose-600">{{ $message }}</div>@enderror
                        <div class="mt-1 text-xs text-slate-500"><i class="bi bi-info-circle"></i> Nomor otomatis — bisa diubah manual jika diperlukan.</div>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-semibold text-slate-700">Tanggal <span class="text-rose-600">*</span></label>
                        <input type="date" name="tanggal" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" 
                               value="{{ old('tanggal', date('Y-m-d')) }}" required>
                        @error('tanggal')
                            <div class="mt-1 text-xs text-rose-600">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-semibold text-slate-700">Tanggal Dibutuhkan</label>
                        <input type="date" name="tanggal_dibutuhkan" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" 
                               value="{{ old('tanggal_dibutuhkan') }}">
                        @error('tanggal_dibutuhkan')
                            <div class="mt-1 text-xs text-rose-600">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-1 block text-sm font-semibold text-slate-700">Keperluan <span class="text-rose-600">*</span></label>
                        <textarea name="keperluan" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" 
                                  rows="3" required>{{ old('keperluan') }}</textarea>
                        @error('keperluan')
                            <div class="mt-1 text-xs text-rose-600">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-1 block text-sm font-semibold text-slate-700">Catatan</label>
                        <textarea name="catatan" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" 
                                  rows="2">{{ old('catatan') }}</textarea>
                        @error('catatan')
                            <div class="mt-1 text-xs text-rose-600">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-cyan-100 bg-white/90 shadow-sm">
            <div class="flex items-center justify-between border-b border-cyan-100 bg-cyan-600 px-5 py-3 text-white">
                <h5 class="mb-0 text-sm font-semibold uppercase tracking-wide">Detail Barang</h5>
                <button type="button" class="inline-flex items-center gap-1 rounded-md bg-white/95 px-3 py-1.5 text-xs font-semibold text-cyan-700 hover:bg-white" onclick="addRow()">
                    <i class="bi bi-plus-circle"></i> Tambah Barang
                </button>
            </div>
            <div class="p-0">
                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse" id="detailTable">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-3 py-2 text-center text-xs font-semibold uppercase tracking-wide text-slate-500" style="width:4%">No</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500" style="width:48%">Jenis &amp; Barang</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500" style="width:10%">Jumlah</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500" style="width:12%">Satuan</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500" style="width:20%">Keterangan</th>
                                <th class="px-3 py-2 text-center text-xs font-semibold uppercase tracking-wide text-slate-500" style="width:6%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="detailBody" class="divide-y divide-slate-100">
                            <tr>
                                <td class="text-center row-number align-middle">1</td>
                                <td>
                                    <div class="d-flex align-items-start gap-2">
                                        <div class="btn-group btn-group-sm flex-shrink-0" role="group" style="margin-top:4px">
                                            <button type="button" class="btn btn-secondary jenis-btn active" data-jenis="atk" onclick="setJenis(this)">ATK</button>
                                            <button type="button" class="btn btn-outline-secondary jenis-btn" data-jenis="material_promosi" onclick="setJenis(this)">MP</button>
                                        </div>
                                        <div class="flex-grow-1 barang-picker">
                                            <input type="hidden" name="details[0][barang_id]" class="barang-id" required>
                                            <input type="text" class="form-control barang-search" placeholder="Ketik kode / nama barang..." autocomplete="off" oninput="filterDropdown(this)" onfocus="showDropdown(this)">
                                        </div>
                                    </div>
                                </td>
                                <td><input type="number" name="details[0][qty_diminta]" class="w-full rounded-md border border-slate-200 px-2 py-1.5 text-sm" min="1" value="{{ old('details.0.qty_diminta', 1) }}" required></td>
                                <td><input type="text" class="w-full rounded-md border border-slate-200 px-2 py-1.5 text-sm satuan-display" readonly placeholder="Satuan"></td>
                                <td><input type="text" name="details[0][keterangan]" class="w-full rounded-md border border-slate-200 px-2 py-1.5 text-sm" placeholder="Keterangan" value="{{ old('details.0.keterangan') }}"></td>
                                <td class="text-center align-middle">
                                    <button type="button" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100" onclick="removeRow(this)"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div>
                <input type="hidden" name="_action" id="form_action" value="{{ Auth::user()->isStaffOC() ? 'submit_manager' : 'draft' }}">
                <div class="flex flex-wrap justify-end gap-2">
                    <a href="{{ route('surat-permintaan.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                    @if(Auth::user()->isStaffOC())
                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700"
                            onclick="document.getElementById('form_action').value='submit_manager'">
                        <i class="bi bi-send-check"></i> Buat &amp; Ajukan ke Manager
                    </button>
                    @else
                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700"
                            onclick="document.getElementById('form_action').value='draft'">
                        <i class="bi bi-save"></i> Simpan Draft
                    </button>
                    @if(Auth::user()->isSuperAdmin())
                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700"
                            onclick="document.getElementById('form_action').value='submit_manager'">
                        <i class="bi bi-send-check"></i> Simpan &amp; Ajukan ke Manager
                    </button>
                    @endif
                    @endif
                </div>
            </div>
        </div>
    </form>
</div>

<style>
.barang-dropdown {
    display: none;
    position: fixed;
    z-index: 99999;
    max-height: 280px; overflow-y: auto;
    background: #fff; border: 1px solid #ced4da; border-radius: 6px;
    box-shadow: 0 6px 20px rgba(0,0,0,.2);
    min-width: 280px;
}
.barang-dropdown .bd-item {
    padding: 7px 12px; cursor: pointer; font-size: .9rem; border-bottom: 1px solid #f0f0f0;
}
.barang-dropdown .bd-item:last-child { border-bottom: none; }
.barang-dropdown .bd-item:hover, .barang-dropdown .bd-item.focused {
    background: #0d6efd; color: #fff;
}
.barang-dropdown .bd-empty { padding: 8px 12px; color: #999; font-size:.85rem; }

.sp-toast-wrap {
    position: fixed;
    top: 84px;
    right: 20px;
    z-index: 100000;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.sp-toast {
    min-width: 320px;
    max-width: 420px;
    border-radius: 12px;
    border: 1px solid #fde68a;
    background: #fffbeb;
    color: #92400e;
    box-shadow: 0 10px 30px rgba(15, 23, 42, .18);
    padding: 12px 14px;
    display: flex;
    align-items: flex-start;
    gap: 10px;
    transform: translateY(-8px);
    opacity: 0;
    transition: all .2s ease;
}

.sp-toast.show {
    transform: translateY(0);
    opacity: 1;
}

.sp-toast i {
    margin-top: 2px;
}

.sp-toast-close {
    margin-left: auto;
    border: 0;
    background: transparent;
    color: #92400e;
    opacity: .7;
    line-height: 1;
}

.sp-toast-close:hover {
    opacity: 1;
}
</style>

<script>
let rowIndex = 1;
const barangsData = @json($barangsJson);
const barangsByJenis = {
    atk: barangsData.filter(b => b.jenis === 'atk'),
    material_promosi: barangsData.filter(b => b.jenis === 'material_promosi'),
};

function showToast(message) {
    let wrap = document.querySelector('.sp-toast-wrap');
    if (!wrap) {
        wrap = document.createElement('div');
        wrap.className = 'sp-toast-wrap';
        document.body.appendChild(wrap);
    }

    const toast = document.createElement('div');
    toast.className = 'sp-toast';
    toast.innerHTML = `
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div class="text-sm">${message}</div>
        <button type="button" class="sp-toast-close" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>
    `;

    wrap.appendChild(toast);

    requestAnimationFrame(() => toast.classList.add('show'));

    const dismiss = () => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 200);
    };

    toast.querySelector('.sp-toast-close').addEventListener('click', dismiss);
    setTimeout(dismiss, 3200);
}

/* ---- Global dropdown (appended to body to avoid table overflow clipping) ---- */
let currentSearchEl = null;
const globalDd = document.createElement('div');
globalDd.className = 'barang-dropdown';
document.body.appendChild(globalDd);

function positionGlobalDd(searchEl) {
    const rect = searchEl.getBoundingClientRect();
    globalDd.style.left = rect.left + 'px';
    globalDd.style.width = Math.max(rect.width, 280) + 'px';
    // Position above: first render off-screen to measure height, then place
    globalDd.style.top = '-9999px';
    globalDd.style.display = 'block';
    const ddH = globalDd.offsetHeight;
    globalDd.style.top = (rect.top - ddH - 2) + 'px';
}

function getJenis(searchEl) {
    const row = searchEl.closest('tr');
    const active = row.querySelector('.jenis-btn.active');
    return active ? active.getAttribute('data-jenis') : 'atk';
}

function renderDropdown(searchEl, keyword) {
    currentSearchEl = searchEl;
    const jenis = getJenis(searchEl);
    const list = barangsByJenis[jenis] || [];
    const kw = keyword.toLowerCase();
    const filtered = kw ? list.filter(b =>
        b.kode_barang.toLowerCase().includes(kw) || b.nama_barang.toLowerCase().includes(kw)
    ) : list;

    if (filtered.length === 0) {
        globalDd.innerHTML = '<div class="bd-empty">Tidak ada barang ditemukan</div>';
    } else {
        globalDd.innerHTML = filtered.map(b =>
            `<div class="bd-item" data-id="${b.id}" data-nama="${b.kode_barang} - ${b.nama_barang}" data-satuan="${b.satuan.nama_satuan}">${b.kode_barang} - ${b.nama_barang}</div>`
        ).join('');
        globalDd.querySelectorAll('.bd-item').forEach(item => {
            item.addEventListener('mousedown', function(e) {
                e.preventDefault();
                selectBarang(searchEl, this.dataset.id, this.dataset.nama, this.dataset.satuan);
            });
        });
    }
    positionGlobalDd(searchEl);
    globalDd.style.display = 'block';
}

function showDropdown(searchEl) {
    renderDropdown(searchEl, searchEl.value);
}

function filterDropdown(searchEl) {
    renderDropdown(searchEl, searchEl.value);
}

function selectBarang(searchEl, id, nama, satuan) {
    const picker = searchEl.closest('.barang-picker');
    const row = searchEl.closest('tr');
    picker.querySelector('.barang-id').value = id;
    searchEl.value = nama;
    globalDd.style.display = 'none';
    currentSearchEl = null;
    const inp = row.querySelector('.satuan-display');
    if (inp) inp.value = satuan;
}

document.addEventListener('click', function(e) {
    if (!e.target.closest('.barang-picker') && !globalDd.contains(e.target)) {
        globalDd.style.display = 'none';
        currentSearchEl = null;
    }
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        globalDd.style.display = 'none';
        currentSearchEl = null;
    }
});

window.addEventListener('scroll', function() {
    if (currentSearchEl && globalDd.style.display !== 'none') {
        positionGlobalDd(currentSearchEl);
    }
}, true);

window.addEventListener('resize', function() {
    if (currentSearchEl && globalDd.style.display !== 'none') {
        positionGlobalDd(currentSearchEl);
    }
});

/* ---- Jenis toggle ---- */
function setJenis(btn) {
    const btnGroup = btn.closest('.btn-group');
    const row = btn.closest('tr');
    const jenis = btn.getAttribute('data-jenis');

    btnGroup.querySelectorAll('.jenis-btn').forEach(b => {
        b.classList.remove('active', 'btn-secondary', 'btn-primary');
        b.classList.add('btn-outline-secondary');
    });
    btn.classList.remove('btn-outline-secondary');
    btn.classList.add('active', jenis === 'atk' ? 'btn-secondary' : 'btn-primary');

    // reset picker
    const picker = row.querySelector('.barang-picker');
    picker.querySelector('.barang-id').value = '';
    const searchEl = picker.querySelector('.barang-search');
    searchEl.value = '';
    picker.querySelector('.barang-dropdown').style.display = 'none';
    const inp = row.querySelector('.satuan-display');
    if (inp) inp.value = '';
}

/* ---- Add / Remove rows ---- */
function addRow() {
    const tbody = document.getElementById('detailBody');
    const idx = rowIndex;
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td class="text-center row-number align-middle">${idx + 1}</td>
        <td>
            <div class="d-flex align-items-start gap-2">
                <div class="btn-group btn-group-sm flex-shrink-0" role="group" style="margin-top:4px">
                    <button type="button" class="btn btn-secondary jenis-btn active" data-jenis="atk" onclick="setJenis(this)">ATK</button>
                    <button type="button" class="btn btn-outline-secondary jenis-btn" data-jenis="material_promosi" onclick="setJenis(this)">MP</button>
                </div>
                <div class="flex-grow-1 barang-picker">
                    <input type="hidden" name="details[${idx}][barang_id]" class="barang-id" required>
                    <input type="text" class="form-control barang-search" placeholder="Ketik kode / nama barang..." autocomplete="off" oninput="filterDropdown(this)" onfocus="showDropdown(this)">
                </div>
            </div>
        </td>
        <td><input type="number" name="details[${idx}][qty_diminta]" class="form-control" min="1" value="1" required></td>
        <td><input type="text" class="form-control satuan-display" readonly placeholder="Satuan"></td>
        <td><input type="text" name="details[${idx}][keterangan]" class="form-control" placeholder="Keterangan"></td>
        <td class="text-center align-middle">
            <button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)"><i class="bi bi-trash"></i></button>
        </td>
    `;
    tbody.appendChild(tr);
    rowIndex++;
    updateRowNumbers();
    tr.querySelector('.barang-search').focus();
}

function removeRow(button) {
    const tbody = document.getElementById('detailBody');
    if (tbody.children.length > 1) {
        button.closest('tr').remove();
        updateRowNumbers();
    } else {
        showToast('Minimal harus ada 1 barang.');
    }
}

function updateRowNumbers() {
    document.querySelectorAll('#detailBody tr').forEach((row, i) => {
        row.querySelector('.row-number').textContent = i + 1;
    });
}

// Validate: semua barang-id harus terisi sebelum submit
document.querySelector('form').addEventListener('submit', function(e) {
    const empties = document.querySelectorAll('.barang-id[value=""]');
    if (empties.length > 0) {
        e.preventDefault();
        empties.forEach(el => {
            el.closest('.barang-picker').querySelector('.barang-search').classList.add('is-invalid');
        });
        showToast('Semua baris barang harus dipilih dari daftar.');
    }
});
document.addEventListener('input', function(e) {
    if (e.target.classList.contains('barang-search')) {
        e.target.classList.remove('is-invalid');
    }
});
</script>
@endsection
