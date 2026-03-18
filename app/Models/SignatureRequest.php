<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SignatureRequest extends Model
{
    protected $fillable = [
        'signature_document_id',
        'user_id',
        'role_name',
        'role_display',
        'urutan',
        'status',
        'token',
        'signed_at',
        'ip_address',
        'catatan',
    ];

    protected $casts = [
        'signed_at' => 'datetime',
        'urutan'    => 'integer',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(SignatureDocument::class, 'signature_document_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getVerifyUrlAttribute(): string
    {
        return $this->token ? route('ttd.verify', $this->token) : '#';
    }

    public function isSigned(): bool
    {
        return $this->status === 'sudah_ttd';
    }
}
