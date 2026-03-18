<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoginHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ip_address',
        'user_agent',
        'device',
        'platform',
        'browser',
        'status',
        'failure_reason',
        'logged_in_at',
        'logged_out_at',
    ];

    protected $casts = [
        'logged_in_at' => 'datetime',
        'logged_out_at' => 'datetime',
    ];

    /**
     * Get the user that owns the login history.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the session duration.
     */
    public function getSessionDurationAttribute()
    {
        if (!$this->logged_out_at) {
            return 'Active';
        }

        $diff = $this->logged_in_at->diff($this->logged_out_at);
        
        if ($diff->h > 0) {
            return $diff->h . 'h ' . $diff->i . 'm';
        }
        
        return $diff->i . 'm ' . $diff->s . 's';
    }

    /**
     * Log a successful login.
     */
    public static function logSuccess($user, $request)
    {
        return static::create([
            'user_id' => $user->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'device' => static::detectDevice($request->userAgent()),
            'platform' => static::detectPlatform($request->userAgent()),
            'browser' => static::detectBrowser($request->userAgent()),
            'status' => 'success',
            'logged_in_at' => now(),
        ]);
    }

    /**
     * Log a failed login attempt.
     */
    public static function logFailure($email, $request, $reason)
    {
        $user = \App\Models\User::where('email', $email)->first();
        
        if ($user) {
            return static::create([
                'user_id' => $user->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'device' => static::detectDevice($request->userAgent()),
                'platform' => static::detectPlatform($request->userAgent()),
                'browser' => static::detectBrowser($request->userAgent()),
                'status' => 'failed',
                'failure_reason' => $reason,
                'logged_in_at' => now(),
            ]);
        }
    }

    private static function detectDevice($userAgent)
    {
        if (preg_match('/mobile/i', $userAgent)) {
            return 'Mobile';
        } elseif (preg_match('/tablet/i', $userAgent)) {
            return 'Tablet';
        }
        return 'Desktop';
    }

    private static function detectPlatform($userAgent)
    {
        if (preg_match('/windows/i', $userAgent)) {
            return 'Windows';
        } elseif (preg_match('/mac/i', $userAgent)) {
            return 'Mac';
        } elseif (preg_match('/linux/i', $userAgent)) {
            return 'Linux';
        } elseif (preg_match('/android/i', $userAgent)) {
            return 'Android';
        } elseif (preg_match('/ios/i', $userAgent)) {
            return 'iOS';
        }
        return 'Unknown';
    }

    private static function detectBrowser($userAgent)
    {
        if (preg_match('/edge/i', $userAgent)) {
            return 'Edge';
        } elseif (preg_match('/chrome/i', $userAgent)) {
            return 'Chrome';
        } elseif (preg_match('/firefox/i', $userAgent)) {
            return 'Firefox';
        } elseif (preg_match('/safari/i', $userAgent)) {
            return 'Safari';
        }
        return 'Unknown';
    }
}
