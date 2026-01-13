<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JugadoresSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('jugadores')->insert([
            ['nombre' => 'Jugador 1', 'equipo_id' => 1],
            ['nombre' => 'Jugador 2', 'equipo_id' => 2]
        ]);
    }
}
