<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EscalasCalificacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('escalas_calificacion')->insert([
            ['codigo' => 'AD', 'descripcion' => 'Logro Destacado', 'rango_minimo' => 18.00, 'rango_maximo' => 20.00, 'aprobado' => true, 'orden' => 1],
            ['codigo' => 'A', 'descripcion' => 'Logro Esperado', 'rango_minimo' => 14.00, 'rango_maximo' => 17.99, 'aprobado' => true, 'orden' => 2],
            ['codigo' => 'B', 'descripcion' => 'En Proceso', 'rango_minimo' => 11.00, 'rango_maximo' => 13.99, 'aprobado' => true, 'orden' => 3],
            ['codigo' => 'C', 'descripcion' => 'En Inicio', 'rango_minimo' => 0.00, 'rango_maximo' => 10.99, 'aprobado' => false, 'orden' => 4],
        ]);
    }
}
