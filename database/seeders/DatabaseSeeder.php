<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        //primer usuario en crearse para que sea el organizador de las jornadas

        User::firstOrCreate(
            ['email' => 'organizador@mundialito.com'],
            [
                'name' => 'Organizador Oficina',
                'password' => 'password123',
            ]
        );

        $this->call([
            JuegoSeeder::class,
        ]);
    }
}
