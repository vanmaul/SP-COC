@extends('layouts.app')

@section('title', 'Backup Management')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-hdd"></i> Backup Management</h2>
        <form action="{{ route('backup.create') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary" onclick="return confirm('Create a new backup? This may take a few minutes.')">
                <i class="bi bi-plus-circle"></i> Create New Backup
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h6>Total Backups</h6>
                            <h2>{{ count($backups) }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h6>Total Size</h6>
                            <h2>{{ collect($backups)->sum('size') > 0 ? number_format(collect($backups)->sum('size') / 1024 / 1024, 2) . ' MB' : '0 MB' }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h6>Latest Backup</h6>
                            <h2>{{ count($backups) > 0 ? $backups[0]['age'] : 'Never' }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            @if(count($backups) > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Filename</th>
                            <th>Date Created</th>
                            <th>Size</th>
                            <th>Age</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($backups as $backup)
                        <tr>
                            <td>
                                <i class="bi bi-file-earmark-zip text-primary"></i>
                                {{ $backup['name'] }}
                            </td>
                            <td>{{ date('d M Y H:i', strtotime($backup['date'])) }}</td>
                            <td>{{ $backup['formatted_size'] }}</td>
                            <td>{{ $backup['age'] }}</td>
                            <td>
                                <a href="{{ route('backup.download', $backup['name']) }}" class="btn btn-sm btn-success ajax-optout" data-no-ajax title="Download">
                                    <i class="bi bi-download"></i> Download
                                </a>
                                <form action="{{ route('backup.destroy', $backup['name']) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this backup?')" title="Delete">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-5 text-muted">
                <i class="bi bi-hdd fs-1"></i>
                <p class="mt-3">No backups available. Create your first backup to get started.</p>
            </div>
            @endif
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h5><i class="bi bi-info-circle"></i> Backup Information</h5>
        </div>
        <div class="card-body">
            <ul>
                <li><strong>Automatic Backups:</strong> Configure scheduled backups in your server's cron jobs</li>
                <li><strong>Retention Policy:</strong> Old backups are automatically deleted based on settings</li>
                <li><strong>Backup Command:</strong> <code>php artisan backup:database</code></li>
                <li><strong>Restore:</strong> Use MySQL command: <code>mysql -u username -p database_name < backup_file.sql</code></li>
            </ul>
        </div>
    </div>
</div>
@endsection
