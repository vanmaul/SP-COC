{{-- Advanced Search Component --}}
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="bi bi-funnel"></i> Advanced Filters</h6>
        <button class="btn btn-sm btn-link" type="button" data-bs-toggle="collapse" data-bs-target="#advancedFilters">
            <i class="bi bi-chevron-down"></i>
        </button>
    </div>
    <div class="collapse" id="advancedFilters">
        <div class="card-body">
            <form method="GET" action="{{ $action }}" id="filterForm">
                <div class="row g-3">
                    @foreach($filters as $filter)
                    <div class="col-md-{{ $filter['col'] ?? '4' }}">
                        <label class="form-label">{{ $filter['label'] }}</label>
                        
                        @if($filter['type'] === 'text')
                            <input type="text" name="{{ $filter['name'] }}" class="form-control" value="{{ request($filter['name']) }}" placeholder="{{ $filter['placeholder'] ?? '' }}">
                        
                        @elseif($filter['type'] === 'select')
                            <select name="{{ $filter['name'] }}" class="form-select">
                                <option value="">{{ $filter['placeholder'] ?? 'All' }}</option>
                                @foreach($filter['options'] as $value => $label)
                                <option value="{{ $value }}" {{ request($filter['name']) == $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        
                        @elseif($filter['type'] === 'multiselect')
                            <select name="{{ $filter['name'] }}[]" class="form-select" multiple size="4">
                                @foreach($filter['options'] as $value => $label)
                                <option value="{{ $value }}" {{ in_array($value, (array) request($filter['name'], [])) ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Hold Ctrl/Cmd to select multiple</small>
                        
                        @elseif($filter['type'] === 'date')
                            <input type="date" name="{{ $filter['name'] }}" class="form-control" value="{{ request($filter['name']) }}">
                        
                        @elseif($filter['type'] === 'daterange')
                            <div class="input-group">
                                <input type="date" name="{{ $filter['name'] }}_from" class="form-control" value="{{ request($filter['name'] . '_from') }}" placeholder="From">
                                <span class="input-group-text">to</span>
                                <input type="date" name="{{ $filter['name'] }}_to" class="form-control" value="{{ request($filter['name'] . '_to') }}" placeholder="To">
                            </div>
                        
                        @elseif($filter['type'] === 'number')
                            <input type="number" name="{{ $filter['name'] }}" class="form-control" value="{{ request($filter['name']) }}" placeholder="{{ $filter['placeholder'] ?? '' }}" min="{{ $filter['min'] ?? '' }}" max="{{ $filter['max'] ?? '' }}">
                        
                        @elseif($filter['type'] === 'checkbox')
                            <div class="form-check">
                                <input type="checkbox" name="{{ $filter['name'] }}" class="form-check-input" value="1" {{ request($filter['name']) ? 'checked' : '' }}>
                                <label class="form-check-label">{{ $filter['checkbox_label'] ?? 'Yes' }}</label>
                            </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                
                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Apply Filters
                    </button>
                    <a href="{{ $action }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Clear Filters
                    </a>
                    @if(isset($export) && $export)
                    <button type="button" class="btn btn-success ms-auto" onclick="exportResults()">
                        <i class="bi bi-file-excel"></i> Export
                    </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function exportResults() {
    const form = document.getElementById('filterForm');
    const url = new URL(form.action);
    const formData = new FormData(form);
    
    // Add export parameter
    url.searchParams.append('export', '1');
    
    // Add all form data to URL
    for (const [key, value] of formData) {
        url.searchParams.append(key, value);
    }
    
    window.location.href = url.toString();
}
</script>
@endpush
