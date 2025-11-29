<?php

namespace Database\Factories;

use App\Models\Asistencia;
use App\Models\Reunion;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Asistencia>
 */
class AsistenciaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $estado = fake()->randomElement(['presente', 'falta', 'licencia']);
        
        return [
            'user_id' => User::factory(),
            'reunion_id' => Reunion::factory(),
            'estado' => $estado,
            'hora_marcado' => $estado === 'presente' ? now() : null,
            'observaciones' => fake()->optional()->sentence(),
        ];
    }

    public function presente(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => 'presente',
            'hora_marcado' => now(),
        ]);
    }

    public function falta(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => 'falta',
            'hora_marcado' => null,
        ]);
    }

    public function licencia(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => 'licencia',
            'observaciones' => fake()->sentence(),
        ]);
    }
}
