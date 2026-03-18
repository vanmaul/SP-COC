<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Satuan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode_satuan',
        'nama_satuan',
        'deskripsi',
    ];

    // Accessor untuk backward compatibility
    public function getKodeAttribute()
    {
        return $this->kode_satuan;
    }

    public function getNamaAttribute()
    {
        return $this->nama_satuan;
    }

    public function barangs(): HasMany
    {
        return $this->hasMany(Barang::class);
    }
}
