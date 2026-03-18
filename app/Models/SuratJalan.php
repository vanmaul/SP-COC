<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class SuratJalan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'nomor_sj',
        'tanggal',
        'surat_permintaan_id',
        'cabang_id',
        'created_by',
        'pengirim_nama',
        'pengirim_jabatan',
        'pengirim_alamat',
        'penerima_nama',
        'penerima_jabatan',
        'penerima_alamat',
        'alamat_tujuan',
        'kendaraan',
        'no_polisi',
        'supir',
        'qr_code',
        'signed_by_oc',
        'signed_at_oc',
        'signed_by_manager',
        'signed_at_manager',
        'signed_by_penerima',
        'signed_at_penerima',
        'catatan_penerima',
        'kondisi_penerimaan',
        'detail_ketidaksesuaian',
        'approved_by_manager',
        'approved_at_manager',
        'catatan_approval_manager',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'signed_at_oc' => 'datetime',
            'signed_at_manager' => 'datetime',
            'signed_at_penerima' => 'datetime',
            'approved_at_manager' => 'datetime',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = Str::uuid();
            }
            if (empty($model->nomor_sj)) {
                $model->nomor_sj = static::generateNomorSJ();
            }
            if (empty($model->qr_code)) {
                $model->qr_code = Str::random(32);
            }
        });
    }

    // Relationships
    public function suratPermintaan(): BelongsTo
    {
        return $this->belongsTo(SuratPermintaan::class);
    }

    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function details(): HasMany
    {
        return $this->hasMany(SuratJalanDetail::class);
    }

    public function signedByOc(): BelongsTo
    {
        return $this->belongsTo(User::class, 'signed_by_oc');
    }

    public function signedByManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'signed_by_manager');
    }

    public function signedByPenerima(): BelongsTo
    {
        return $this->belongsTo(User::class, 'signed_by_penerima');
    }

    public function approvedByManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_manager');
    }

    // Helper Methods
    public static function generateNomorSJ(): string
    {
        $year = date('Y');
        $lastSJ = static::whereYear('tanggal', $year)
            ->orderBy('id', 'desc')
            ->first();
        
        $number = $lastSJ ? (int) substr($lastSJ->nomor_sj, -4) + 1 : 1;
        
        return sprintf('SJ/OC/%s/%04d', $year, $number);
    }

    public function getStatusTextAttribute(): string
    {
        return match($this->status) {
            'draft' => 'Draft',
            'menunggu_approval' => 'Menunggu Approval Manager',
            'disetujui_manager' => 'Disetujui Manager',
            'dikirim' => 'Sedang Dikirim',
            'diterima' => 'Diterima',
            'selesai' => 'Selesai',
            'ditolak' => 'Ditolak',
            default => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'draft' => 'secondary',
            'menunggu_approval' => 'warning',
            'disetujui_manager' => 'primary',
            'dikirim' => 'info',
            'diterima' => 'success',
            'selesai' => 'success',
            'ditolak' => 'danger',
            default => 'secondary',
        };
    }

    public function canForwardToManager(): bool
    {
        return $this->status === 'draft';
    }

    public function canApproveByManager(): bool
    {
        return $this->status === 'menunggu_approval';
    }

    public function canPrint(): bool
    {
        return in_array($this->status, ['disetujui_manager', 'dikirim', 'diterima', 'selesai']);
    }

    public function canSend(): bool
    {
        return $this->status === 'disetujui_manager';
    }

    public function getTotalItemsAttribute(): int
    {
        return $this->details()->sum('qty');
    }

    public function getQrCodeUrlAttribute(): string
    {
        return route('surat-jalan.verify', $this->qr_code);
    }
}
