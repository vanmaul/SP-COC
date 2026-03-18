@extends('layouts.app')

@section('title', 'Manajemen Users')

@section('content')
<style>
.usr-wrap { padding: 1.5rem; }

/* ── Page header ─────────────────────────────────────────────── */
.usr-title { font-size:1.25rem; font-weight:700; color:#111827; letter-spacing:-.02em; margin:0; }
.usr-sub   { font-size:.8rem; color:#6b7280; margin-top:.15rem; }

/* ── Primary button ──────────────────────────────────────────── */
.usr-btn-primary {
    display:inline-flex; align-items:center; gap:.4rem;
    background:#2563eb; color:#fff; border:1px solid #2563eb;
    font-size:.82rem; font-weight:500; padding:.45rem 1rem;
    border-radius:.5rem; text-decoration:none; transition:background .15s;
}
.usr-btn-primary:hover { background:#1d4ed8; color:#fff; border-color:#1d4ed8; }

/* ── Alert ───────────────────────────────────────────────────── */
.usr-alert {
    display:flex; align-items:center; justify-content:space-between; gap:.75rem;
    padding:.75rem 1rem; border-radius:.5rem; font-size:.82rem; font-weight:500;
    background:#f0fdf4; color:#15803d; border:1px solid #bbf7d0; margin-bottom:1.25rem;
}
.usr-alert .close-btn { background:none; border:none; color:#6b7280; cursor:pointer; font-size:1rem; line-height:1; padding:0; }
.usr-alert .close-btn:hover { color:#111827; }

/* ── Card ────────────────────────────────────────────────────── */
.usr-card {
    background:#fff; border:1px solid #e5e7eb; border-radius:.75rem; overflow:hidden;
}
.usr-card-header {
    display:flex; align-items:center; justify-content:space-between;
    padding:.85rem 1.25rem; border-bottom:1px solid #e5e7eb;
}
.usr-card-title { font-size:.83rem; font-weight:600; color:#111827; margin:0; }

/* ── Table ───────────────────────────────────────────────────── */
.usr-table { width:100%; border-collapse:collapse; font-size:.82rem; }
.usr-table th {
    padding:.6rem 1rem; font-size:.68rem; font-weight:600;
    text-transform:uppercase; letter-spacing:.06em; color:#6b7280;
    border-bottom:1px solid #e5e7eb; background:#f9fafb; white-space:nowrap;
}
.usr-table td {
    padding:.75rem 1rem; color:#111827; border-bottom:1px solid #f3f4f6; vertical-align:middle;
}
.usr-table tbody tr:last-child td { border-bottom:none; }
.usr-table tbody tr:hover td { background:#f9fafb; }

/* ── Role badges ─────────────────────────────────────────────── */
.rb { display:inline-flex; align-items:center; font-size:.68rem; font-weight:500; padding:.2rem .55rem; border-radius:999px; border:1px solid; white-space:nowrap; }
.rb-super   { background:#fdf4ff; color:#9333ea; border-color:#e9d5ff; }
.rb-manager { background:#eff6ff; color:#2563eb; border-color:#bfdbfe; }
.rb-ra      { background:#ecfeff; color:#0891b2; border-color:#a5f3fc; }
.rb-kc      { background:#f0fdf4; color:#16a34a; border-color:#bbf7d0; }
.rb-kd      { background:#fff7ed; color:#ea580c; border-color:#fed7aa; }
.rb-oc      { background:#fefce8; color:#ca8a04; border-color:#fde68a; }
.rb-cabang  { background:#f5f3ff; color:#7c3aed; border-color:#ddd6fe; }
.rb-default { background:#f3f4f6; color:#6b7280; border-color:#e5e7eb; }

/* ── Status badge ────────────────────────────────────────────── */
.sb-active   { background:#f0fdf4; color:#16a34a; border:1px solid #bbf7d0; border-radius:999px; font-size:.68rem; font-weight:500; padding:.2rem .6rem; }
.sb-inactive { background:#f3f4f6; color:#6b7280; border:1px solid #e5e7eb; border-radius:999px; font-size:.68rem; font-weight:500; padding:.2rem .6rem; }

/* ── Action buttons ──────────────────────────────────────────── */
.ab { display:inline-flex; align-items:center; justify-content:center; width:30px; height:30px; border-radius:.4rem; border:1px solid #e5e7eb; background:#fff; color:#6b7280; cursor:pointer; text-decoration:none; transition:all .15s; font-size:.8rem; }
.ab:hover        { background:#f3f4f6; color:#111827; }
.ab-edit:hover   { background:#fffbeb; color:#d97706; border-color:#fde68a; }
.ab-delete:hover  { background:#fef2f2; color:#dc2626; border-color:#fecaca; }
.ab-remote:hover  { background:#eff6ff; color:#2563eb; border-color:#bfdbfe; }
</style>
<div class="usr-wrap">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="usr-title"><i class="bi bi-people me-2" style="color:#2563eb;font-size:1.1rem;"></i>Manajemen Users</p>
            <p class="usr-sub">Kelola akun pengguna dan hak akses sistem</p>
        </div>
        <a href="{{ route('users.create') }}" class="usr-btn-primary">
            <i class="bi bi-plus"></i> Tambah User
        </a>
    </div>

    {{-- Alert --}}
    @if(session('success'))
    <div class="usr-alert" id="usrAlert">
        <span><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</span>
        <button class="close-btn" onclick="document.getElementById('usrAlert').remove()">&#x2715;</button>
    </div>
    @endif

    {{-- Table Card --}}
    <div class="usr-card">
        <div class="usr-card-header">
            <p class="usr-card-title">Daftar Pengguna <span style="color:#9ca3af;font-weight:400;">({{ $users->total() }})</span></p>
        </div>
        <div style="overflow-x:auto;">
            <table class="usr-table">
                <thead>
                    <tr>
                        <th class="ps-4">Username</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Cabang</th>
                        <th>Status</th>
                        <th class="pe-4 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td class="ps-4"><span style="font-weight:600;">{{ $user->username }}</span></td>
                        <td>{{ $user->name }}</td>
                        <td style="color:#6b7280;">{{ $user->email }}</td>
                        <td>
                            @foreach($user->roles as $role)
                            @php
                                $slug = $role->name ?? '';
                                $cls = match(true) {
                                    str_contains($slug,'super')   => 'rb-super',
                                    str_contains($slug,'manager') => 'rb-manager',
                                    str_contains($slug,'report_analyst') || str_contains($slug,'ra') => 'rb-ra',
                                    str_contains($slug,'kepala_cabang')  => 'rb-kc',
                                    str_contains($slug,'staff_oc') || str_contains($slug,'oc') => 'rb-oc',
                                    str_contains($slug,'cabang')  => 'rb-cabang',
                                    default => 'rb-default',
                                };
                            @endphp
                            <span class="rb {{ $cls }}">{{ $role->display_name }}</span>
                            @endforeach
                        </td>
                        <td style="color:#6b7280;">{{ $user->cabang->nama ?? '-' }}</td>
                        <td>
                            @if($user->is_active)
                                <span class="sb-active">Aktif</span>
                            @else
                                <span class="sb-inactive">Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="pe-4 text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('users.edit', $user) }}" class="ab ab-edit" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($user->id !== auth()->id() && !session('impersonating_original_id'))
                                {{-- Remote button: super admin only, non-self --}}
                                @php $isNotSuperAdmin = !$user->roles->contains('name','super_admin'); @endphp
                                @if(auth()->user()->isSuperAdmin() && $isNotSuperAdmin)
                                <form method="POST" action="{{ route('impersonate.start', $user) }}" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="ab ab-remote" title="Remote — masuk sebagai user ini">
                                        <i class="bi bi-person-fill-lock"></i>
                                    </button>
                                </form>
                                @endif
                                <button type="button"
                                    class="ab ab-delete"
                                    title="Hapus"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteUserModal"
                                    data-delete-action="{{ route('users.destroy', $user) }}"
                                    data-delete-name="{{ $user->name }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5" style="color:#9ca3af;">
                            <i class="bi bi-inbox" style="font-size:1.5rem;display:block;margin-bottom:.5rem;"></i>
                            Tidak ada data user
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div style="padding:.75rem 1.25rem; border-top:1px solid #f3f4f6;">
            {{ $users->links() }}
        </div>
        @endif
    </div>
</div>

<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteUserModalLabel">Hapus Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="deleteDialogBody">
                Apakah kamu yakin ingin menghapus pengguna ini? Tindakan ini tidak dapat dibatalkan.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const modalEl = document.getElementById('deleteUserModal');
    if (!modalEl) return;

    modalEl.addEventListener('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;
        if (!trigger) return;

        const action = trigger.getAttribute('data-delete-action');
        const name = trigger.getAttribute('data-delete-name') || 'user ini';

        const form = document.getElementById('deleteForm');
        const body = document.getElementById('deleteDialogBody');

        if (form && action) form.action = action;
        if (body) {
            body.textContent = 'Apakah kamu yakin ingin menghapus pengguna "' + name + '"? Tindakan ini tidak dapat dibatalkan.';
        }
    });
})();
</script>
@endsection
