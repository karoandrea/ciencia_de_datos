<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GradosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('grados')->insert([
            ['nombre_grado' => '1ro Secundaria', 'nivel' => 'Secundaria', 'orden' => 1],
            ['nombre_grado' => '2do Secundaria', 'nivel' => 'Secundaria', 'orden' => 2],
            ['nombre_grado' => '3ro Secundaria', 'nivel' => 'Secundaria', 'orden' => 3],
            ['nombre_grado' => '4to Secundaria', 'nivel' => 'Secundaria', 'orden' => 4],
            ['nombre_grado' => '5to Secundaria', 'nivel' => 'Secundaria', 'orden' => 5],
        ]);
    }
}
