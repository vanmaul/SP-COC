<?php

namespace Database\Factories;

use App\Models\SuratPermintaan;
use App\Models\User;
use App\Models\Cabang;
use App\Models\Divisi;
use Illuminate\Database\Eloquent\Factories\Factory;

class SuratPermintaanFactory extends Factory
{
    protected $model = SuratPermintaan::class;

    public function definition(): array
    {
        return [
            'nomor_sp' => 'SP/OC/' . date('Y') . '/' . str_pad(fake()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'cabang_id' => Cabang::factory(),
            'divisi_id' => Divisi::factory(),
            'user_id' => User::factory(),
            'tanggal' => fake()->dateTimeBetween('-1 month', 'now'),
            'status' => fake()->randomElement(['draft', 'diajukan', 'disetujui_kepala_cabang', 'disetujui_manager']),
            'keperluan' => fake()->sentence(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
        ]);
    }

    public function diajukan(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'diajukan',
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'disetujui_manager',
            'approved_by_kepala_cabang' => User::factory(),
            'approved_at_kepala_cabang' => now()->subDays(2),
            'approved_by_manager' => User::factory(),
            'approved_at_manager' => now()->subDay(),
        ]);
    }
}
