<?php

namespace Database\Seeders;

use App\Models\Acta;
use App\Models\Asistencia;
use App\Models\Documento;
use App\Models\Reunion;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear usuarios de prueba
        $secretario = User::create([
            'name' => 'Juan Secretario',
            'email' => 'secretario@esen.edu.pe',
            'password' => Hash::make('password'),
            'rol' => 'secretario',
            'activo' => true,
        ]);

        $miembro = User::create([
            'name' => 'María Miembro',
            'email' => 'miembro@esen.edu.pe',
            'password' => Hash::make('password'),
            'rol' => 'miembro',
            'activo' => true,
        ]);

        // Crear 2 reuniones
        $reunion1 = Reunion::create([
            'titulo' => 'Reunión de Coordinación Académica',
            'agenda' => 'Revisión del plan de estudios 2025',
            'fecha_hora' => now()->addDays(7)->setTime(14, 0),
            'lugar' => 'Sala de Reuniones Principal',
            'estado' => 'programada',
            'created_by' => $secretario->id,
        ]);

        $reunion2 = Reunion::create([
            'titulo' => 'Sesión de Evaluación Curricular',
            'agenda' => 'Evaluación de resultados del semestre anterior',
            'fecha_hora' => now()->subDays(10)->setTime(10, 0),
            'lugar' => 'Auditorio Central',
            'estado' => 'finalizada',
            'created_by' => $secretario->id,
        ]);

        // Crear asistencias para reunión finalizada
        Asistencia::create([
            'reunion_id' => $reunion2->id,
            'user_id' => $secretario->id,
            'estado' => 'presente',
        ]);

        Asistencia::create([
            'reunion_id' => $reunion2->id,
            'user_id' => $miembro->id,
            'estado' => 'presente',
        ]);

        // Crear 1 acta aprobada
        Acta::create([
            'reunion_id' => $reunion2->id,
            'codigo_acta' => 'ACTA-' . now()->year . '-001',
            'contenido' => '<h2>Acta de Reunión</h2><p>Se llevó a cabo la sesión de evaluación curricular con la asistencia de todos los miembros del comité.</p><h3>Acuerdos:</h3><ul><li>Aprobar las modificaciones al plan de estudios</li><li>Programar siguiente reunión para el 15 de diciembre</li></ul>',
            'estado_acta' => 'aprobada',
            'fecha_aprobacion' => now()->subDays(5),
        ]);

        // Crear 2 documentos
        Documento::create([
            'user_id' => $secretario->id,
            'titulo' => 'Currículo de Enfermería 2025',
            'descripcion' => 'Plan de estudios actualizado para el año académico 2025',
            'categoria' => 'curriculo',
            'fecha_documento' => now()->subDays(15),
            'ruta_archivo' => 'documentos/2024/11/ejemplo_curriculo.pdf',
            'tipo_archivo' => 'pdf',
            'nombre_archivo_original' => 'curriculo_enfermeria_2025.pdf',
            'tamaño_archivo' => 1024000, // 1MB
        ]);

        Documento::create([
            'user_id' => $secretario->id,
            'titulo' => 'Resolución N° 045-2024',
            'descripcion' => 'Resolución de aprobación de modificaciones curriculares',
            'categoria' => 'resolucion',
            'fecha_documento' => now()->subDays(20),
            'ruta_archivo' => 'documentos/2024/11/ejemplo_resolucion.pdf',
            'tipo_archivo' => 'pdf',
            'nombre_archivo_original' => 'resolucion_045_2024.pdf',
            'tamaño_archivo' => 512000, // 512KB
        ]);
    }
}
