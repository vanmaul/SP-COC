<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class StockLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'barang_id',
        'tipe',
        'qty_before',
        'qty_change',
        'qty_after',
        'referensi_type',
        'referensi_id',
        'keterangan',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'qty_before' => 'integer',
            'qty_change' => 'integer',
            'qty_after' => 'integer',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = Str::uuid();
            }
        });
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function referensi()
    {
        return $this->morphTo('referensi', 'referensi_type', 'referensi_id');
    }

    public function getTipeTextAttribute(): string
    {
        return match($this->tipe) {
            'masuk' => 'Stok Masuk',
            'keluar' => 'Stok Keluar',
            'adjustment' => 'Adjustment',
            'opname' => 'Stock Opname',
            default => $this->tipe,
        };
    }

    public function getTipeColorAttribute(): string
    {
        return match($this->tipe) {
            'masuk' => 'success',
            'keluar' => 'danger',
            'adjustment' => 'warning',
            'opname' => 'info',
            default => 'secondary',
        };
    }
}
