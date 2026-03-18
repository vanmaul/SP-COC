<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratPembelianDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'surat_pembelian_id',
        'barang_id',
        'kode_barang',
        'nama_barang',
        'satuan',
        'qty',
        'harga_estimasi',
        'subtotal',
        'qty_diterima',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'harga_estimasi' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'qty_diterima' => 'integer',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        
        static::saving(function ($model) {
            $model->subtotal = $model->qty * $model->harga_estimasi;
        });
    }

    public function suratPembelian(): BelongsTo
    {
        return $this->belongsTo(SuratPembelian::class);
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }
}
