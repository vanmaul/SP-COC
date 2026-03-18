<?php

namespace Database\Factories;

use App\Models\Divisi;
use Illuminate\Database\Eloquent\Factories\Factory;

class DivisiFactory extends Factory
{
    protected $model = Divisi::class;

    public function definition(): array
    {
        $suffix = strtoupper(fake()->unique()->bothify('??##'));

        return [
            'kode_divisi' => 'DIV-' . $suffix,
            'nama_divisi' => 'Divisi ' . fake()->words(2, true),
            'deskripsi' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
