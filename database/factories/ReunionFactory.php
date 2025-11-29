<?php

namespace Database\Factories;

use App\Models\Reunion;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reunion>
 */
class ReunionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $fechaHora = fake()->dateTimeBetween('-3 months', '+1 month');
        
        return [
            'titulo' => fake()->sentence(4),
            'fecha_hora' => $fechaHora,
            'lugar' => fake()->randomElement([
                'Sala de Reuniones Principal',
                'Auditorio ESEN',
                'Aula Magna',
                'Sala de Juntas',
                'Oficina del Comité',
            ]),
            'agenda' => fake()->paragraph(3),
            'estado' => fake()->randomElement(['programada', 'en_curso', 'finalizada', 'cancelada']),
            'created_by' => User::factory(),
        ];
    }

    public function programada(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => 'programada',
            'fecha_hora' => fake()->dateTimeBetween('now', '+1 month'),
        ]);
    }

    public function finalizada(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => 'finalizada',
            'fecha_hora' => fake()->dateTimeBetween('-3 months', '-1 week'),
        ]);
    }
}
