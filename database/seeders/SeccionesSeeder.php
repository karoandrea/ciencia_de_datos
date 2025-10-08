<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeccionesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('secciones')->insert([
            ['nombre_seccion' => 'A', 'descripcion' => 'Sección A'],
            ['nombre_seccion' => 'B', 'descripcion' => 'Sección B'],
            ['nombre_seccion' => 'C', 'descripcion' => 'Sección C'],
            ['nombre_seccion' => 'D', 'descripcion' => 'Sección D'],
        ]);
    }
}
