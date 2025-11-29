<?php

namespace Database\Factories;

use App\Models\Documento;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Documento>
 */
class DocumentoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categoria = fake()->randomElement(['curriculo', 'resolucion', 'otro']);
        $tiposArchivo = ['PDF' => 'application/pdf', 'DOC' => 'application/msword', 'DOCX' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        $tipoArchivo = fake()->randomElement(array_keys($tiposArchivo));
        $nombreArchivo = fake()->word() . '.' . strtolower($tipoArchivo);
        
        return [
            'user_id' => User::factory(),
            'titulo' => match($categoria) {
                'curriculo' => 'Currículo Vitae - ' . fake()->name(),
                'resolucion' => 'Resolución N° ' . fake()->numberBetween(1, 500) . ' - ' . fake()->words(3, true),
                default => fake()->sentence(3),
            },
            'descripcion' => fake()->optional()->paragraph(),
            'ruta_archivo' => 'documentos/' . $nombreArchivo,
            'tipo_archivo' => $tipoArchivo,
            'categoria' => $categoria,
            'fecha_documento' => fake()->dateTimeBetween('-1 year', 'now'),
            'nombre_archivo_original' => $nombreArchivo,
            'tamaño_archivo' => fake()->numberBetween(10000, 5000000), // Entre 10KB y 5MB
        ];
    }

    public function curriculo(): static
    {
        return $this->state(fn (array $attributes) => [
            'categoria' => 'curriculo',
            'titulo' => 'Currículo Vitae - ' . fake()->name(),
        ]);
    }

    public function resolucion(): static
    {
        return $this->state(fn (array $attributes) => [
            'categoria' => 'resolucion',
            'titulo' => 'Resolución N° ' . fake()->numberBetween(1, 500) . ' - ' . fake()->words(3, true),
        ]);
    }
}
