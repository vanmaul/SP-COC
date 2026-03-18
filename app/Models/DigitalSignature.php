<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class DigitalSignature extends Model
{
    protected $fillable = [
        'signable_type',
        'signable_id',
        'user_id',
        'role_name',
        'role_display',
        'action',
        'token',
        'signed_at',
        'ip_address',
    ];

    protected $casts = [
        'signed_at' => 'datetime',
    ];

    /**
     * Polymorphic relation: SP, SJ, or SPB
     */
    public function signable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * The user who signed/approved
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the public verification URL for this signature.
     */
    public function getVerifyUrlAttribute(): string
    {
        return route('signature.verify', $this->token);
    }

    /**
     * Scope: get all signatures for a given model instance.
     */
    public function scopeForDocument($query, Model $document)
    {
        return $query->where('signable_type', get_class($document))
                     ->where('signable_id', $document->id)
                     ->orderBy('signed_at');
    }
}
