<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cabang extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode_cabang',
        'nama_cabang',
        'alamat',
        'kota',
        'provinsi',
        'kode_pos',
        'telepon',
        'email',
        'pic_name',
        'pic_phone',
        'latitude',
        'longitude',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function suratPermintaans(): HasMany
    {
        return $this->hasMany(SuratPermintaan::class);
    }

    public function suratJalans(): HasMany
    {
        return $this->hasMany(SuratJalan::class);
    }

    public function getFullAddressAttribute(): string
    {
        return "{$this->alamat}, {$this->kota}, {$this->provinsi} {$this->kode_pos}";
    }

    // Accessor for backward-compatible ->nama and ->kode references in views
    public function getNamaAttribute(): ?string
    {
        return $this->nama_cabang;
    }

    public function getKodeAttribute(): ?string
    {
        return $this->kode_cabang;
    }
}
