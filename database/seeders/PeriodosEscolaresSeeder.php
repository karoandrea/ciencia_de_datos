<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PeriodosEscolaresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('periodos_escolares')->insert([
            ['nombre_periodo' => 'Primer Bimestre', 'anio_escolar' => 2025, 'fecha_inicio' => '2025-03-01', 'fecha_fin' => '2025-04-30'],
            ['nombre_periodo' => 'Segundo Bimestre', 'anio_escolar' => 2025, 'fecha_inicio' => '2025-05-01', 'fecha_fin' => '2025-06-30'],
            ['nombre_periodo' => 'Tercer Bimestre', 'anio_escolar' => 2025, 'fecha_inicio' => '2025-08-01', 'fecha_fin' => '2025-09-30'],
            ['nombre_periodo' => 'Cuarto Bimestre', 'anio_escolar' => 2025, 'fecha_inicio' => '2025-10-01', 'fecha_fin' => '2025-12-15'],
        ]);
    }
}
