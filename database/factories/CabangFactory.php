<?php

namespace Database\Factories;

use App\Models\Cabang;
use App\Models\Divisi;
use Illuminate\Database\Eloquent\Factories\Factory;

class CabangFactory extends Factory
{
    protected $model = Cabang::class;

    public function definition(): array
    {
        $kode = 'CBG-' . strtoupper(fake()->unique()->bothify('??##'));

        return [
            'kode_cabang' => $kode,
            'nama_cabang' => 'Cabang ' . fake()->city(),
            'divisi_id' => Divisi::factory(),
            'alamat' => fake()->streetAddress(),
            'kota' => fake()->city(),
            'provinsi' => fake()->state(),
            'kode_pos' => fake()->postcode(),
            'telepon' => fake()->phoneNumber(),
            'email' => fake()->safeEmail(),
            'pic_name' => fake()->name(),
            'pic_phone' => fake()->phoneNumber(),
            'is_active' => true,
        ];
    }
}
