<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // 👈 IMPORTANTE: Agregamos la importación del modelo User

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ProductoSeeder::class,
        ]);

        // 2. Aquí mismo creamos tu nuevo usuario administrador
        User::create([
            'name' => 'Santino',
            'email' => 'patriciobenitez347@gmail.com',
            'password' => bcrypt('12345678'),
        ]);
    }
}