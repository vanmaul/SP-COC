@extends('layouts.app')

@section('title', 'Konfigurasi Approval Flow - ' . $moduleLabel)

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">Konfigurasi Approval Flow</h2>
                    <p class="text-muted">{{ $moduleLabel }}</p>
                </div>
                <a href="{{ route('approval-flows.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <form action="{{ route('approval-flows.update', $moduleName) }}" method="POST" id="approvalFlowForm">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-diagram-3"></i> Level Approval</h5>
            </div>
            <div class="card-body">
                <div id="flowLevels">
                    @forelse($flows as $index => $flow)
                    <div class="flow-level card mb-3" data-level="{{ $index }}">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <div class="level-number bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        {{ $index + 1 }}
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Role</label>
                                    <select name="flows[{{ $index }}][role_id]" class="form-select" required>
                                        <option value="">Pilih Role</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->id }}" {{ $flow->role_id == $role->id ? 'selected' : '' }}>
                                                {{ $role->display_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">SLA (Jam)</label>
                                    <input type="number" name="flows[{{ $index }}][sla_hours]" class="form-control" value="{{ $flow->sla_hours }}" min="1" placeholder="24">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Keterangan</label>
                                    <input type="text" name="flows[{{ $index }}][description]" class="form-control" value="{{ $flow->description }}" placeholder="Opsional">
                                </div>
                                <div class="col-md-2 text-end">
                                    <label class="form-label d-block">&nbsp;</label>
                                    <div class="form-check form-switch d-inline-block me-2">
                                        <input type="checkbox" name="flows[{{ $index }}][is_optional]" class="form-check-input" id="optional{{ $index }}" {{ $flow->is_optional ? 'checked' : '' }}>
                                        <label class="form-check-label" for="optional{{ $index }}">Opsional</label>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-danger" onclick="removeLevel(this)">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="alert alert-info">
                        Belum ada level approval. Klik tombol "Tambah Level" untuk menambah.
                    </div>
                    @endforelse
                </div>

                <button type="button" class="btn btn-success" onclick="addLevel()">
                    <i class="bi bi-plus-circle"></i> Tambah Level
                </button>
            </div>
            <div class="card-footer">
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Konfigurasi
                    </button>
                </div>
            </div>
        </div>
    </form>

    <!-- Info -->
    <div class="card mt-3 border-warning">
        <div class="card-body">
            <h6 class="text-warning"><i class="bi bi-exclamation-triangle"></i> Perhatian</h6>
            <ul class="mb-0 small">
                <li>Level approval akan diurutkan dari atas ke bawah</li>
                <li>Setiap level harus memiliki role yang berbeda</li>
                <li>Perubahan hanya berlaku untuk transaksi baru</li>
                <li>Transaksi yang sedang berjalan tidak terpengaruh</li>
                <li>SLA adalah target waktu approval dalam satuan jam (kosongkan jika tidak ada SLA)</li>
                <li>Level opsional dapat di-skip jika diperlukan</li>
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let levelCounter = {{ $flows->count() }};

function addLevel() {
    const flowLevels = document.getElementById('flowLevels');
    const newLevel = document.createElement('div');
    newLevel.className = 'flow-level card mb-3';
    newLevel.setAttribute('data-level', levelCounter);
    
    newLevel.innerHTML = `
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-auto">
                    <div class="level-number bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        ${levelCounter + 1}
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Role</label>
                    <select name="flows[${levelCounter}][role_id]" class="form-select" required>
                        <option value="">Pilih Role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->display_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">SLA (Jam)</label>
                    <input type="number" name="flows[${levelCounter}][sla_hours]" class="form-control" min="1" placeholder="24">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Keterangan</label>
                    <input type="text" name="flows[${levelCounter}][description]" class="form-control" placeholder="Opsional">
                </div>
                <div class="col-md-2 text-end">
                    <label class="form-label d-block">&nbsp;</label>
                    <div class="form-check form-switch d-inline-block me-2">
                        <input type="checkbox" name="flows[${levelCounter}][is_optional]" class="form-check-input" id="optional${levelCounter}">
                        <label class="form-check-label" for="optional${levelCounter}">Opsional</label>
                    </div>
                    <button type="button" class="btn btn-sm btn-danger" onclick="removeLevel(this)">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    `;
    
    flowLevels.appendChild(newLevel);
    levelCounter++;
    updateLevelNumbers();
}

function removeLevel(button) {
    if (document.querySelectorAll('.flow-level').length <= 1) {
        alert('Minimal harus ada 1 level approval!');
        return;
    }
    
    if (confirm('Apakah Anda yakin ingin menghapus level ini?')) {
        button.closest('.flow-level').remove();
        updateLevelNumbers();
    }
}

function updateLevelNumbers() {
    const levels = document.querySelectorAll('.flow-level');
    levels.forEach((level, index) => {
        level.querySelector('.level-number').textContent = index + 1;
        level.setAttribute('data-level', index);
        
        // Update input names
        level.querySelectorAll('select, input').forEach(input => {
            const name = input.getAttribute('name');
            if (name) {
                input.setAttribute('name', name.replace(/\[\d+\]/, `[${index}]`));
            }
        });
    });
}

// Form validation
document.getElementById('approvalFlowForm').addEventListener('submit', function(e) {
    const roles = [];
    let valid = true;
    
    document.querySelectorAll('select[name*="role_id"]').forEach(select => {
        const roleId = select.value;
        if (roleId) {
            if (roles.includes(roleId)) {
                alert('Role tidak boleh duplikat! Setiap level harus memiliki role yang berbeda.');
                valid = false;
                e.preventDefault();
                return;
            }
            roles.push(roleId);
        }
    });
});
</script>
@endpush

@push('styles')
<style>
    .flow-level {
        transition: all 0.2s;
    }
    .flow-level:hover {
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .level-number {
        font-size: 1.2rem;
        font-weight: bold;
    }
</style>
@endpush
