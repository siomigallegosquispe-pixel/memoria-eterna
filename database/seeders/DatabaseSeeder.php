<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = env('MEMORIA_ADMIN_PASSWORD');

        if (empty($password)) {
            throw new RuntimeException(
                'Debes configurar MEMORIA_ADMIN_PASSWORD en el archivo .env.'
            );
        }

        User::firstOrCreate(
            [
                'email' => 'siomigallegosquispe@gmail.com',
            ],
            [
                'name' => 'Siomara Gallegos Quispe',
                'password' => Hash::make($password),
                'role' => 'administrador',
                'is_active' => true,
            ]
        );
    }
}
