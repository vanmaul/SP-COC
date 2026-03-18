<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #0d6efd; color: white; padding: 20px; text-align: center; }
        .content { background: #f8f9fa; padding: 20px; margin: 20px 0; border-radius: 5px; }
        .button { display: inline-block; padding: 10px 20px; background: #0d6efd; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .badge { padding: 5px 10px; border-radius: 3px; font-size: 12px; font-weight: bold; }
        .badge-success { background: #28a745; color: white; }
        .badge-danger { background: #dc3545; color: white; }
        .badge-warning { background: #ffc107; color: black; }
        .badge-info { background: #17a2b8; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>📧 OCMS - Notification</h2>
        </div>
        
        <div class="content">
            @if($action === 'approved')
                <h3>✅ Surat Permintaan Approved</h3>
                <p>Dear {{ $sp->user->name }},</p>
                <p>Your Surat Permintaan has been <strong>APPROVED</strong> by {{ $user }}.</p>
            @elseif($action === 'rejected')
                <h3>❌ Surat Permintaan Rejected</h3>
                <p>Dear {{ $sp->user->name }},</p>
                <p>Your Surat Permintaan has been <strong>REJECTED</strong> by {{ $user }}.</p>
            @elseif($action === 'revised')
                <h3>🔄 Revision Requested</h3>
                <p>Dear {{ $sp->user->name }},</p>
                <p>{{ $user }} has requested <strong>REVISIONS</strong> to your Surat Permintaan.</p>
            @elseif($action === 'submitted')
                <h3>📝 New Surat Permintaan Submitted</h3>
                <p>Dear Approver,</p>
                <p>A new Surat Permintaan has been submitted and requires your approval.</p>
            @endif

            <hr>
            
            <table style="width: 100%; margin: 20px 0;">
                <tr>
                    <td><strong>Nomor SP:</strong></td>
                    <td>{{ $sp->nomor_sp }}</td>
                </tr>
                <tr>
                    <td><strong>Tanggal:</strong></td>
                    <td>{{ $sp->tanggal->format('d F Y') }}</td>
                </tr>
                <tr>
                    <td><strong>Cabang:</strong></td>
                    <td>{{ $sp->cabang->nama }}</td>
                </tr>
                <tr>
                    <td><strong>Status:</strong></td>
                    <td>
                        <span class="badge badge-{{ match($sp->status) {
                            'disetujui' => 'success',
                            'ditolak' => 'danger',
                            'revisi' => 'warning',
                            default => 'info'
                        } }}">
                            {{ strtoupper($sp->status) }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td><strong>Keperluan:</strong></td>
                    <td>{{ $sp->keperluan }}</td>
                </tr>
            </table>

            @if($note)
            <div style="background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; margin: 20px 0;">
                <strong>Note:</strong><br>
                {{ $note }}
            </div>
            @endif

            <p style="text-align: center; margin-top: 30px;">
                <a href="{{ route('surat-permintaan.show', $sp->id) }}" class="button">
                    View Details
                </a>
            </p>
        </div>
        
        <div class="footer">
            <p>This is an automated email from OCMS. Please do not reply.</p>
            <p>&copy; {{ date('Y') }} OCMS - Operational Commercial Management System</p>
        </div>
    </div>
</body>
</html>
