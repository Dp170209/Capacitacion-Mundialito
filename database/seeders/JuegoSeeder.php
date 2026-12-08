<?php

namespace Database\Seeders;

use App\Models\Juego;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JuegoSeeder extends Seeder
{
    /**
     * se corre la seed de los juegos que habran para el mundialito
     */
    public function run(): void
    {
        $juegos = [
            ['nombre' => 'Billar', 'disponible' => true],
            ['nombre' => 'Futbolín', 'disponible' => true],
            ['nombre' => 'Juegos de mesa', 'disponible' => true],
            ['nombre' => 'Arcade', 'disponible' => true],
            ['nombre' => 'Nintendo', 'disponible' => true],
            ['nombre' => 'Jenga gigante', 'disponible' => true],
        ];

        foreach ($juegos as $juego) {
            Juego::firstOrCreate(['nombre' => $juego['nombre']], $juego);
        }
    }
}
