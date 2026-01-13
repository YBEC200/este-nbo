<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PartidosSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('partidos')->insert([
            [
                'equipo_local_id' => 1,
                'equipo_visitante_id' => 2,
                'fecha' => Carbon::now()
            ]
        ]);
    }
}

