@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
@php $activeTab = session('tab', 'info'); @endphp

<style>
.prof-avatar {
    width:80px;height:80px;border-radius:20px;
    display:flex;align-items:center;justify-content:center;
    font-size:2rem;font-weight:800;color:#fff;
    background:linear-gradient(135deg,#3b82f6,#1d4ed8);
    flex-shrink:0;box-shadow:0 4px 16px rgba(59,130,246,.35);
}
.prof-avatar img {
    width:100%;height:100%;border-radius:20px;object-fit:cover;
}
.prof-photo-input {
    width:100%;border:1.5px dashed #cbd5e1;border-radius:10px;
    padding:10px 12px;font-size:.85rem;background:#f8fafc;color:#334155;
}
.prof-photo-help { font-size:.72rem;color:#94a3b8;margin-top:4px; }
.prof-card {
    background:#fff;border-radius:16px;
    box-shadow:0 2px 12px rgba(15,23,42,.07);overflow:hidden;
}
.prof-tab-btn {
    padding:10px 20px;border:none;background:transparent;
    font-size:.85rem;font-weight:600;color:#64748b;border-radius:8px;
    cursor:pointer;transition:all .15s;display:flex;align-items:center;gap:7px;
}
.prof-tab-btn.active { background:#eff6ff;color:#1d4ed8; }
.prof-tab-btn:hover:not(.active) { background:#f8fafc;color:#334155; }
.prof-input {
    width:100%;border:1.5px solid #e2e8f0;border-radius:9px;
    padding:10px 14px;font-size:.875rem;color:#0f172a;
    background:#fff;transition:border-color .15s;outline:none;
}
.prof-input:focus { border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.12); }
.prof-input[readonly] { background:#f8fafc;color:#64748b;cursor:default; }
.prof-label { font-size:.75rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:#64748b;margin-bottom:5px;display:block; }
.prof-save {
    padding:10px 24px;background:linear-gradient(135deg,#3b82f6,#1d4ed8);
    color:#fff;border:none;border-radius:9px;font-size:.875rem;font-weight:600;
    cursor:pointer;transition:all .15s;box-shadow:0 2px 8px rgba(59,130,246,.3);
    display:inline-flex;align-items:center;gap:7px;
}
.prof-save:hover { transform:translateY(-1px);box-shadow:0 4px 14px rgba(59,130,246,.4); }
.role-chip {
    display:inline-flex;align-items:center;gap:6px;padding:4px 12px;border-radius:99px;
    font-size:.75rem;font-weight:700;background:#eff6ff;color:#1d4ed8;
}
</style>

<div class="container-fluid" style="max-width:820px;">

    {{-- PAGE HEADER --}}
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="prof-avatar">
            @if($user->profile_photo_url)
                <img src="{{ $user->profile_photo_url }}" alt="Foto Profil">
            @else
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            @endif
        </div>
        <div>
            <h4 style="margin:0 0 2px;font-weight:800;font-size:1.25rem;">{{ auth()->user()->name }}</h4>
            <div style="font-size:.8rem;color:#64748b;">{{ auth()->user()->email }}</div>
            <div class="mt-1">
                @foreach(auth()->user()->roles as $role)
                <span class="role-chip">
                    <i class="bi bi-shield-check"></i>
                    {{ ucwords(str_replace('_', ' ', $role->name)) }}
                </span>
                @endforeach
            </div>
        </div>
    </div>

    {{-- FLASH --}}
    @if(session('success'))
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;border-radius:10px;padding:12px 16px;margin-bottom:20px;display:flex;align-items:center;gap:10px;font-size:.875rem;font-weight:600;">
        <i class="bi bi-check-circle-fill" style="color:#22c55e;font-size:1rem;flex-shrink:0;"></i>
        {{ session('success') }}
    </div>
    @endif

    <div class="prof-card">
        {{-- TABS --}}
        <div style="padding:16px 20px 0;border-bottom:1px solid #f1f5f9;display:flex;gap:4px;">
            <button class="prof-tab-btn {{ $activeTab === 'info' ? 'active' : '' }}" onclick="switchTab('info')">
                <i class="bi bi-person"></i> Info Profil
            </button>
            <button class="prof-tab-btn {{ $activeTab === 'password' ? 'active' : '' }}" onclick="switchTab('password')">
                <i class="bi bi-lock"></i> Ubah Password
            </button>
        </div>

        {{-- TAB: INFO PROFIL --}}
        <div id="tab-info" style="padding:28px;display:{{ $activeTab === 'info' ? 'block' : 'none' }};">
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" data-no-ajax>
                @csrf @method('PUT')
                <div class="row g-4">
                    <div class="col-12">
                        <label class="prof-label">Foto Profil</label>
                        <input type="file" name="profile_photo" class="prof-photo-input" accept="image/png,image/jpeg,image/webp">
                        <div class="prof-photo-help">Format: JPG, PNG, WEBP. Maksimal 2MB.</div>
                        @error('profile_photo')<div style="color:#ef4444;font-size:.75rem;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="prof-label">Nama Lengkap</label>
                        <input type="text" name="name" class="prof-input" value="{{ old('name', $user->name) }}" required>
                        @error('name')<div style="color:#ef4444;font-size:.75rem;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="prof-label">Username</label>
                        <input type="text" class="prof-input" value="{{ $user->username }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="prof-label">Email</label>
                        <input type="email" name="email" class="prof-input" value="{{ old('email', $user->email) }}" required>
                        @error('email')<div style="color:#ef4444;font-size:.75rem;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="prof-label">No. Telepon</label>
                        <input type="text" name="phone" class="prof-input" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 08123456789">
                        @error('phone')<div style="color:#ef4444;font-size:.75rem;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="prof-label">Cabang</label>
                        <input type="text" class="prof-input" value="{{ $user->cabang->nama_cabang ?? '-' }}" readonly>
                    </div>
                    <div class="col-12">
                        <div style="display:flex;align-items:center;gap:10px;padding-top:4px;">
                            <button type="submit" class="prof-save">
                                <i class="bi bi-check2"></i> Simpan Perubahan
                            </button>
                            <span style="font-size:.75rem;color:#94a3b8;">Cabang hanya bisa diubah oleh Admin</span>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- TAB: UBAH PASSWORD --}}
        <div id="tab-password" style="padding:28px;display:{{ $activeTab === 'password' ? 'block' : 'none' }};">
            <form method="POST" action="{{ route('profile.password') }}" data-no-ajax>
                @csrf @method('PUT')
                <div class="row g-4" style="max-width:480px;">
                    <div class="col-12">
                        <label class="prof-label">Password Saat Ini</label>
                        <input type="password" name="current_password" class="prof-input" required autocomplete="current-password">
                        @error('current_password')<div style="color:#ef4444;font-size:.75rem;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="prof-label">Password Baru</label>
                        <input type="password" name="password" class="prof-input" required autocomplete="new-password">
                        @error('password')<div style="color:#ef4444;font-size:.75rem;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="prof-label">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="prof-input" required autocomplete="new-password">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="prof-save" style="background:linear-gradient(135deg,#10b981,#065f46);box-shadow:0 2px 8px rgba(16,185,129,.3);"
                            onmouseover="this.style.boxShadow='0 4px 14px rgba(16,185,129,.4)'"
                            onmouseout="this.style.boxShadow='0 2px 8px rgba(16,185,129,.3)'">
                            <i class="bi bi-lock-fill"></i> Ubah Password
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function switchTab(tab) {
    document.getElementById('tab-info').style.display      = tab === 'info'     ? 'block' : 'none';
    document.getElementById('tab-password').style.display  = tab === 'password' ? 'block' : 'none';
    document.querySelectorAll('.prof-tab-btn').forEach(function(btn) { btn.classList.remove('active'); });
    event.currentTarget.classList.add('active');
}
</script>
@endsection
