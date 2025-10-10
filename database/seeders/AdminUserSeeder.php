<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buscar o crear usuario admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@tylingo.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('admin123'),
                'role' => 'admin'
            ]
        );

        // Si ya existe, actualizar role a admin
        if (!$admin->wasRecentlyCreated) {
            $admin->update([
                'role' => 'admin',
                'password' => Hash::make('admin123')
            ]);
        }

        $this->command->info('Usuario admin creado/actualizado correctamente.');
        $this->command->info('Email: admin@tylingo.com');
        $this->command->info('Password: admin123');
    }
}
