<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #ffc107; color: black; padding: 20px; text-align: center; }
        .content { background: #f8f9fa; padding: 20px; margin: 20px 0; border-radius: 5px; }
        .sp-item { background: white; padding: 15px; margin: 10px 0; border-left: 4px solid #0d6efd; border-radius: 3px; }
        .button { display: inline-block; padding: 10px 20px; background: #0d6efd; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>⏰ Pending Approvals Reminder</h2>
        </div>
        
        <div class="content">
            <p>Dear {{ $user->name }},</p>
            
            <p>You have <strong>{{ $pendingApprovals->count() }}</strong> pending approval(s) that require your attention:</p>

            @foreach($pendingApprovals as $sp)
            <div class="sp-item">
                <h4 style="margin: 0 0 10px 0;">{{ $sp->nomor_sp }}</h4>
                <table style="width: 100%; font-size: 14px;">
                    <tr>
                        <td width="120"><strong>Tanggal:</strong></td>
                        <td>{{ $sp->tanggal->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Cabang:</strong></td>
                        <td>{{ $sp->cabang->nama }}</td>
                    </tr>
                        <td><strong>Submitted by:</strong></td>
                        <td>{{ $sp->user->name }}</td>
                    </tr>
                    <tr>
                        <td><strong>Days pending:</strong></td>
                        <td>{{ now()->diffInDays($sp->created_at) }} days</td>
                    </tr>
                </table>
                <p style="margin-top: 10px;">
                    <a href="{{ route('surat-permintaan.show', $sp->id) }}" class="button" style="font-size: 14px; padding: 8px 15px;">
                        Review Now
                    </a>
                </p>
            </div>
            @endforeach

            <p style="margin-top: 20px;">Please review and process these approvals at your earliest convenience.</p>
        </div>
        
        <div class="footer">
            <p>This is an automated reminder from OCMS. Please do not reply.</p>
            <p>&copy; {{ date('Y') }} OCMS - Operational Commercial Management System</p>
        </div>
    </div>
</body>
</html>
