<?php

namespace Database\Seeders;

use App\Models\Acta;
use App\Models\Asistencia;
use App\Models\Documento;
use App\Models\Reunion;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatosPruebaSeeder extends Seeder
{
    /**
     * Seed datos de prueba para el sistema ESEN
     */
    public function run(): void
    {
        $this->command->info('🌱 Iniciando seed de datos de prueba...');

        // 1. Crear usuarios
        $this->command->info('📝 Creando usuarios...');
        
        // Secretarios
        $secretario1 = User::firstOrCreate(
            ['email' => 'secretario@esen.edu.pe'],
            [
                'name' => 'María González',
                'email' => 'secretario@esen.edu.pe',
                'password' => bcrypt('password'),
                'rol' => 'secretario',
                'activo' => true,
                'email_verified_at' => now(),
            ]
        );
        
        $secretario2 = User::firstOrCreate(
            ['email' => 'jperez@esen.edu.pe'],
            [
                'name' => 'Juan Pérez',
                'email' => 'jperez@esen.edu.pe',
                'password' => bcrypt('password'),
                'rol' => 'secretario',
                'activo' => true,
                'email_verified_at' => now(),
            ]
        );

        // Miembros del comité (10 miembros activos)
        $miembros = User::factory()->count(10)->miembro()->create([
            'password' => bcrypt('password'),
        ]);

        // Un miembro inactivo para prueba
        $miembroInactivo = User::firstOrCreate(
            ['email' => 'inactivo@esen.edu.pe'],
            [
                'name' => 'Miembro Inactivo',
                'email' => 'inactivo@esen.edu.pe',
                'password' => bcrypt('password'),
                'rol' => 'miembro',
                'activo' => false,
                'email_verified_at' => now(),
            ]
        );

        $this->command->info("✅ Creados " . ($miembros->count() + 3) . " usuarios");

        // 2. Crear reuniones
        $this->command->info('📅 Creando reuniones...');
        
        $reunionesFinalizadas = Reunion::factory()->count(5)->finalizada()->create([
            'created_by' => $secretario1->id,
        ]);

        $reunionesProgramadas = Reunion::factory()->count(3)->programada()->create([
            'created_by' => $secretario1->id,
        ]);

        $todasReuniones = $reunionesFinalizadas->merge($reunionesProgramadas);
        $this->command->info("✅ Creadas {$todasReuniones->count()} reuniones");

        // 3. Crear asistencias para cada reunión
        $this->command->info('✅ Registrando asistencias...');
        
        foreach ($todasReuniones as $reunion) {
            // Todos los miembros activos tienen asistencia registrada
            foreach ($miembros as $miembro) {
                Asistencia::factory()->create([
                    'user_id' => $miembro->id,
                    'reunion_id' => $reunion->id,
                    'estado' => fake()->randomElement(['presente', 'falta', 'licencia']),
                ]);
            }
            
            // Los secretarios también asisten
            Asistencia::factory()->presente()->create([
                'user_id' => $secretario1->id,
                'reunion_id' => $reunion->id,
            ]);
        }
        
        $this->command->info("✅ Creadas asistencias para todas las reuniones");

        // 4. Crear actas para las reuniones finalizadas
        $this->command->info('📄 Creando actas...');
        
        foreach ($reunionesFinalizadas->take(3) as $reunion) {
            $estadoActa = fake()->randomElement(['borrador', 'aprobada']);
            
            if ($estadoActa === 'aprobada') {
                Acta::factory()->aprobada()->create([
                    'reunion_id' => $reunion->id,
                    'codigo_acta' => Acta::generarCodigoActa(),
                    'aprobada_por' => $secretario1->id,
                ]);
            } else {
                Acta::factory()->borrador()->create([
                    'reunion_id' => $reunion->id,
                    'codigo_acta' => Acta::generarCodigoActa(),
                ]);
            }
        }
        
        $this->command->info("✅ Creadas 3 actas");

        // 5. Crear documentos
        $this->command->info('📚 Creando documentos...');
        
        // Documentos subidos por secretarios
        Documento::factory()->count(5)->resolucion()->create([
            'user_id' => $secretario1->id,
        ]);
        
        Documento::factory()->count(3)->curriculo()->create([
            'user_id' => $secretario2->id,
        ]);
        
        Documento::factory()->count(7)->create([
            'user_id' => $secretario1->id,
        ]);
        
        $this->command->info("✅ Creados 15 documentos");

        $this->command->info('');
        $this->command->info('🎉 ¡Datos de prueba creados exitosamente!');
        $this->command->info('');
        $this->command->info('👤 Usuarios de prueba:');
        $this->command->info('   - Secretario 1: secretario@esen.edu.pe / password');
        $this->command->info('   - Secretario 2: jperez@esen.edu.pe / password');
        $this->command->info('   - Miembros: Varios usuarios con contraseña "password"');
        $this->command->info('');
    }
}
