<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SignatureDocument extends Model
{
    protected $fillable = [
        'judul',
        'deskripsi',
        'file_path',
        'file_original_name',
        'file_mime',
        'file_size',
        'uploaded_by',
        'status',
    ];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function requests(): HasMany
    {
        return $this->hasMany(SignatureRequest::class)->orderBy('urutan');
    }

    public function pendingRequests(): HasMany
    {
        return $this->hasMany(SignatureRequest::class)->where('status', 'menunggu')->orderBy('urutan');
    }

    public function signedRequests(): HasMany
    {
        return $this->hasMany(SignatureRequest::class)->where('status', 'sudah_ttd')->orderBy('urutan');
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'draft'        => 'Draft',
            'menunggu_ttd' => 'Menunggu TTD',
            'selesai'      => 'Selesai',
            'ditolak'      => 'Ditolak',
            default        => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'draft'        => 'secondary',
            'menunggu_ttd' => 'warning',
            'selesai'      => 'success',
            'ditolak'      => 'danger',
            default        => 'secondary',
        };
    }

    public function isFileViewable(): bool
    {
        return in_array($this->file_mime, ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg']);
    }
}
