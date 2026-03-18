@extends('layouts.app')

@section('title', 'System Settings')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-gear"></i> System Settings</h2>

    <div class="row">
        <div class="col-md-3">
            <div class="list-group">
                <a href="#company" class="list-group-item list-group-item-action active" data-bs-toggle="list">
                    <i class="bi bi-building"></i> Company Info
                </a>
                <a href="#email" class="list-group-item list-group-item-action" data-bs-toggle="list">
                    <i class="bi bi-envelope"></i> Email Configuration
                </a>
                <a href="#notification" class="list-group-item list-group-item-action" data-bs-toggle="list">
                    <i class="bi bi-bell"></i> Notifications
                </a>
                <a href="#system" class="list-group-item list-group-item-action" data-bs-toggle="list">
                    <i class="bi bi-sliders"></i> System
                </a>
                <a href="#security" class="list-group-item list-group-item-action" data-bs-toggle="list">
                    <i class="bi bi-shield-lock"></i> Security
                </a>
            </div>
        </div>

        <div class="col-md-9">
            <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="tab-content">
                    <!-- Company Settings -->
                    <div class="tab-pane fade show active" id="company">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Company Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Company Name</label>
                                    <input type="text" name="company_name" class="form-control" value="{{ $settings['company']['company_name'] ?? '' }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Address</label>
                                    <textarea name="company_address" class="form-control" rows="3">{{ $settings['company']['company_address'] ?? '' }}</textarea>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Phone</label>
                                        <input type="text" name="company_phone" class="form-control" value="{{ $settings['company']['company_phone'] ?? '' }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="company_email" class="form-control" value="{{ $settings['company']['company_email'] ?? '' }}">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Company Logo</label>
                                    <input type="file" name="company_logo" class="form-control" accept="image/*">
                                    @if(isset($settings['company']['company_logo']))
                                        <img src="{{ asset('storage/' . $settings['company']['company_logo']) }}" alt="Logo" class="mt-2" style="max-height: 100px;">
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Email Settings -->
                    <div class="tab-pane fade" id="email">
                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0">Email Configuration</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Mail Driver</label>
                                    <select name="mail_driver" class="form-select">
                                        <option value="smtp" {{ ($settings['email']['mail_driver'] ?? 'smtp') == 'smtp' ? 'selected' : '' }}>SMTP</option>
                                        <option value="sendmail" {{ ($settings['email']['mail_driver'] ?? '') == 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                                    </select>
                                </div>
                                <div class="row">
                                    <div class="col-md-8 mb-3">
                                        <label class="form-label">SMTP Host</label>
                                        <input type="text" name="mail_host" class="form-control" value="{{ $settings['email']['mail_host'] ?? '' }}">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">SMTP Port</label>
                                        <input type="number" name="mail_port" class="form-control" value="{{ $settings['email']['mail_port'] ?? '' }}">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">SMTP Username</label>
                                    <input type="text" name="mail_username" class="form-control" value="{{ $settings['email']['mail_username'] ?? '' }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">SMTP Password</label>
                                    <input type="password" name="mail_password" class="form-control" placeholder="Leave blank to keep current">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">From Name</label>
                                    <input type="text" name="mail_from_name" class="form-control" value="{{ $settings['email']['mail_from_name'] ?? '' }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notification Settings -->
                    <div class="tab-pane fade" id="notification">
                        <div class="card">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0">Notification Settings</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" name="enable_email_notifications" value="1" 
                                        {{ ($settings['notification']['enable_email_notifications'] ?? false) ? 'checked' : '' }}>
                                    <label class="form-check-label">Enable Email Notifications</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" name="notification_approval_email" value="1"
                                        {{ ($settings['notification']['notification_approval_email'] ?? false) ? 'checked' : '' }}>
                                    <label class="form-check-label">Send Email on Approval Required</label>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Reminder Days Before Due Date</label>
                                    <input type="number" name="notification_reminder_days" class="form-control" 
                                        value="{{ $settings['notification']['notification_reminder_days'] ?? 3 }}" min="1" max="30">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- System Settings -->
                    <div class="tab-pane fade" id="system">
                        <div class="card">
                            <div class="card-header bg-secondary text-white">
                                <h5 class="mb-0">System Configuration</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Items Per Page</label>
                                    <input type="number" name="items_per_page" class="form-control" 
                                        value="{{ $settings['system']['items_per_page'] ?? 20 }}" min="10" max="100">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Session Timeout (minutes)</label>
                                    <input type="number" name="session_timeout" class="form-control" 
                                        value="{{ $settings['system']['session_timeout'] ?? 120 }}" min="15" max="480">
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" name="auto_backup_enabled" value="1"
                                        {{ ($settings['system']['auto_backup_enabled'] ?? false) ? 'checked' : '' }}>
                                    <label class="form-check-label">Enable Automatic Backup</label>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Backup Retention Days</label>
                                    <input type="number" name="backup_retention_days" class="form-control" 
                                        value="{{ $settings['system']['backup_retention_days'] ?? 30 }}" min="7" max="365">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Security Settings -->
                    <div class="tab-pane fade" id="security">
                        <div class="card">
                            <div class="card-header bg-danger text-white">
                                <h5 class="mb-0">Security Settings</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" name="enable_2fa" value="1"
                                        {{ ($settings['system']['enable_2fa'] ?? false) ? 'checked' : '' }}>
                                    <label class="form-check-label">Enable Two-Factor Authentication (2FA)</label>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Minimum Password Length</label>
                                    <input type="number" name="password_min_length" class="form-control" 
                                        value="{{ $settings['system']['password_min_length'] ?? 8 }}" min="6" max="20">
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" name="password_require_special" value="1">
                                    <label class="form-check-label">Require Special Characters in Password</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" name="password_require_numbers" value="1">
                                    <label class="form-check-label">Require Numbers in Password</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-save"></i> Save All Settings
                    </button>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-lg">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
