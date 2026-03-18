<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class SuratPembelian extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'nomor_spb',
        'tanggal',
        'created_by',
        'status',
        'supplier_nama',
        'supplier_alamat',
        'supplier_telepon',
        'keperluan',
        'tanggal_dibutuhkan',
        'total_estimasi',
        'approved_by',
        'approved_at',
        'catatan_approval',
        'rejected_by',
        'rejected_at',
        'alasan_penolakan',
        'no_po',
        'tanggal_po',
        'received_by',
        'received_at',
        'catatan_penerimaan',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'tanggal_dibutuhkan' => 'date',
            'tanggal_po' => 'date',
            'total_estimasi' => 'decimal:2',
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
            'received_at' => 'datetime',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = Str::uuid();
            }
            if (empty($model->nomor_spb)) {
                $model->nomor_spb = static::generateNomorSPB();
            }
        });
    }

    // Relationships
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function details(): HasMany
    {
        return $this->hasMany(SuratPembelianDetail::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejectedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    // Helper Methods
    public static function generateNomorSPB(): string
    {
        $year = date('Y');
        // withTrashed() agar nomor soft-deleted tidak dipakai ulang
        $lastSPB = static::withTrashed()
            ->whereYear('tanggal', $year)
            ->orderBy('id', 'desc')
            ->first();

        $number = $lastSPB ? (int) substr($lastSPB->nomor_spb, -4) + 1 : 1;

        // Safety: jika nomor sudah ada (misal karena race condition), increment lagi
        while (static::withTrashed()->where('nomor_spb', sprintf('SPB/OC/%s/%04d', $year, $number))->exists()) {
            $number++;
        }

        return sprintf('SPB/OC/%s/%04d', $year, $number);
    }

    public function getStatusTextAttribute(): string
    {
        return match($this->status) {
            'draft' => 'Draft',
            'diajukan' => 'Diajukan',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            'selesai' => 'Selesai',
            default => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'draft' => 'secondary',
            'diajukan' => 'info',
            'disetujui' => 'success',
            'ditolak' => 'danger',
            'selesai' => 'primary',
            default => 'secondary',
        };
    }

    public function canEdit(): bool
    {
        return in_array($this->status, ['draft']);
    }

    public function canSubmit(): bool
    {
        return $this->status === 'draft' && $this->details()->count() > 0;
    }

    public function canApprove(): bool
    {
        return $this->status === 'diajukan';
    }

    public function canReceive(): bool
    {
        return $this->status === 'disetujui';
    }

    public function getTotalItemsAttribute(): int
    {
        return $this->details()->sum('qty');
    }

    public function calculateTotal(): void
    {
        $this->total_estimasi = $this->details()->sum('subtotal');
        $this->save();
    }
}
