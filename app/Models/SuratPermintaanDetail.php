<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratPermintaanDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'surat_permintaan_id',
        'barang_id',
        'qty_diminta',
        'qty_disetujui',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'qty_diminta' => 'integer',
            'qty_disetujui' => 'integer',
        ];
    }

    public function suratPermintaan(): BelongsTo
    {
        return $this->belongsTo(SuratPermintaan::class);
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function getQtyFinalAttribute(): int
    {
        return $this->qty_disetujui ?? $this->qty_diminta;
    }
}
