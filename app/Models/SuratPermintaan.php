<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class SuratPermintaan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'nomor_sp',
        'tanggal',
        'cabang_id',
        'divisi_id',
        'user_id',
        'status',
        'keperluan',
        'catatan',
        'tanggal_dibutuhkan',
        'approved_by_kepala_cabang',
        'approved_at_kepala_cabang',
        'catatan_kepala_cabang',
        'approved_by_ra',
        'approved_at_ra',
        'catatan_ra',
        'forwarded_to_manager_at',
        'approved_by_manager',
        'approved_at_manager',
        'catatan_manager',
        'processed_by_oc',
        'processed_at_oc',
        'revised_by',
        'revised_at',
        'catatan_revisi',
        'rejected_by',
        'rejected_at',
        'alasan_penolakan',
        'jenis_permintaan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'tanggal_dibutuhkan' => 'date',
            'approved_at_kepala_cabang' => 'datetime',
            'approved_at_ra' => 'datetime',
            'forwarded_to_manager_at' => 'datetime',
            'approved_at_manager' => 'datetime',
            'processed_at_oc' => 'datetime',
            'revised_at' => 'datetime',
            'rejected_at' => 'datetime',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = Str::uuid();
            }
            if (empty($model->nomor_sp)) {
                $model->nomor_sp = static::generateNomorSP();
            }
        });
    }

    // Relationships
    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class);
    }

    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function details(): HasMany
    {
        return $this->hasMany(SuratPermintaanDetail::class);
    }

    public function suratJalan(): HasOne
    {
        return $this->hasOne(SuratJalan::class);
    }

    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

    public function approvedByRA(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_ra')->withTrashed();
    }

    public function approvedByManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_manager')->withTrashed();
    }

    public function processedByOc(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by_oc')->withTrashed();
    }

    public function revisedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'revised_by')->withTrashed();
    }

    public function rejectedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by')->withTrashed();
    }

    // Helper Methods
    public static function generateNomorSP(): string
    {
        $year = date('Y');
        $lastSP = static::whereYear('tanggal', $year)
            ->orderBy('id', 'desc')
            ->first();
        
        $number = $lastSP ? (int) substr($lastSP->nomor_sp, -4) + 1 : 1;
        
        return sprintf('SP/OC/%s/%04d', $year, $number);
    }

    public function getStatusTextAttribute(): string
    {
        return config('ocms.status')[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return config('ocms.status_colors')[$this->status] ?? 'secondary';
    }

    public function canEdit(): bool
    {
        return in_array($this->status, ['draft', 'revisi']);
    }

    public function canSubmit(): bool
    {
        return in_array($this->status, ['draft', 'revisi']) && $this->details()->count() > 0;
    }

    public function canApproveByKepalaCabang(): bool
    {
        return $this->status === 'diajukan';
    }

    public function canApproveByRA(): bool
    {
        return $this->status === 'disetujui_kepala_cabang';
    }

    public function canApproveByManager(): bool
    {
        return $this->status === 'disetujui_ra' && !is_null($this->forwarded_to_manager_at);
    }

    public function canProcessByOC(): bool
    {
        return in_array($this->status, ['disetujui', 'disetujui_manager', 'diproses_oc']);
    }

    public function getTotalItemsAttribute(): int
    {
        return $this->details()->sum('qty_diminta');
    }
}
