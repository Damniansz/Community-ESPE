<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Usuario administrador
    User::create([
        'name' => 'Admin',
        'email' => 'admin@espe.edu.ec',
        'password' => Hash::make('password'),
        'role' => 'administrador',
        'email_verified_at' => now()
    ]);

    // Usuario votante de ejemplo
    User::create([
        'name' => 'Votante Prueba',
        'email' => 'votante@espe.edu.ec',
        'password' => Hash::make('password'),
        'role' => 'votante',
        'email_verified_at' => now()
    ]);
    }
}
