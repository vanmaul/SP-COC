<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode_kategori',
        'nama_kategori',
        'jenis',
        'deskripsi',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function barangs(): HasMany
    {
        return $this->hasMany(Barang::class);
    }

    // Accessor for backward-compatible ->nama and ->kode references in views
    public function getNamaAttribute(): ?string
    {
        return $this->nama_kategori;
    }

    public function getKodeAttribute(): ?string
    {
        return $this->kode_kategori;
    }
}
