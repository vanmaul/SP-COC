<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Divisi extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode_divisi',
        'nama_divisi',
        'deskripsi',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function cabangs(): HasMany
    {
        return $this->hasMany(Cabang::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function suratPermintaans(): HasMany
    {
        return $this->hasMany(SuratPermintaan::class);
    }

    // Accessor for backward-compatible ->nama and ->kode references in views
    public function getNamaAttribute(): ?string
    {
        return $this->nama_divisi;
    }

    public function getKodeAttribute(): ?string
    {
        return $this->kode_divisi;
    }
}
