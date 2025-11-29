<?php

namespace Database\Factories;

use App\Models\Acta;
use App\Models\Reunion;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Acta>
 */
class ActaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reunion_id' => Reunion::factory(),
            'codigo_acta' => 'ACTA-' . date('Y') . '-' . str_pad(fake()->unique()->numberBetween(1, 999), 3, '0', STR_PAD_LEFT),
            'contenido' => fake()->paragraphs(5, true),
            'ruta_archivo' => null,
            'estado_acta' => fake()->randomElement(['borrador', 'aprobada']),
            'fecha_aprobacion' => null,
            'aprobada_por' => null,
        ];
    }

    public function borrador(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado_acta' => 'borrador',
            'fecha_aprobacion' => null,
            'aprobada_por' => null,
        ]);
    }

    public function aprobada(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'estado_acta' => 'aprobada',
                'fecha_aprobacion' => now(),
                'aprobada_por' => User::factory()->secretario(),
            ];
        });
    }
}
