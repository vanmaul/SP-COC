<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode_barang',
        'jenis',
        'nama_barang',
        'kategori_id',
        'satuan_id',
        'deskripsi',
        'harga_beli',
        'harga_jual',
        'stok',
        'minimal_stok',
        'lokasi_gudang',
        'merk',
        'spesifikasi',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'harga_beli' => 'decimal:2',
            'harga_jual' => 'decimal:2',
            'stok' => 'integer',
            'minimal_stok' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    // Accessor untuk backward compatibility
    public function getKodeAttribute()
    {
        return $this->kode_barang;
    }

    public function getNamaAttribute()
    {
        return $this->nama_barang;
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function satuan(): BelongsTo
    {
        return $this->belongsTo(Satuan::class);
    }

    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

    public function stockLogs(): HasMany
    {
        return $this->hasMany(StockLog::class);
    }

    public function suratPermintaanDetails(): HasMany
    {
        return $this->hasMany(SuratPermintaanDetail::class);
    }

    // Helper Methods
    public function isLowStock(): bool
    {
        return $this->stok <= $this->minimal_stok;
    }

    public function getStockPercentageAttribute(): float
    {
        if ($this->minimal_stok == 0) {
            return 100;
        }
        return ($this->stok / $this->minimal_stok) * 100;
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->stok == 0) {
            return 'empty';
        }
        if ($this->isLowStock()) {
            return 'low';
        }
        return 'normal';
    }

    public function getStockStatusColorAttribute(): string
    {
        return match($this->stock_status) {
            'empty' => 'danger',
            'low' => 'warning',
            'normal' => 'success',
            default => 'secondary',
        };
    }
}
