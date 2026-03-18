{{-- Global Search Component --}}
<form method="GET" action="{{ route('search.global') }}" class="d-flex" style="max-width: 400px;">
    <div class="input-group">
        <input type="text" name="q" class="form-control" placeholder="Search..." value="{{ request('q') }}" aria-label="Search">
        <select name="module" class="form-select" style="max-width: 150px;">
            <option value="">All Modules</option>
            <option value="surat_permintaan" {{ request('module') == 'surat_permintaan' ? 'selected' : '' }}>Surat Permintaan</option>
            <option value="surat_jalan" {{ request('module') == 'surat_jalan' ? 'selected' : '' }}>Surat Jalan</option>
            <option value="surat_pembelian" {{ request('module') == 'surat_pembelian' ? 'selected' : '' }}>Surat Pembelian</option>
            <option value="barang" {{ request('module') == 'barang' ? 'selected' : '' }}>Barang</option>
            <option value="users" {{ request('module') == 'users' ? 'selected' : '' }}>Users</option>
        </select>
        <button class="btn btn-primary" type="submit">
            <i class="bi bi-search"></i>
        </button>
    </div>
</form>

<style>
.global-search-results {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 0.25rem;
    max-height: 400px;
    overflow-y: auto;
    z-index: 1050;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}
</style>
