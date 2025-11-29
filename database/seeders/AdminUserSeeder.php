<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Verificar si ya existe el usuario admin
        $adminExists = User::where('email', 'admin@esen.edu')->exists();

        if (!$adminExists) {
            User::create([
                'name' => 'Administrador ESEN',
                'email' => 'admin@esen.edu',
                'password' => Hash::make('admin123'),
                'rol' => 'admin',
                'activo' => true,
                'email_verified_at' => now(),
            ]);

            $this->command->info('✅ Usuario administrador creado exitosamente');
            $this->command->info('📧 Email: admin@esen.edu');
            $this->command->info('🔑 Password: admin123');
            $this->command->warn('⚠️  IMPORTANTE: Cambia la contraseña después del primer acceso');
        } else {
            $this->command->warn('⚠️  El usuario administrador ya existe');
        }
    }
}
