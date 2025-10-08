<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CursosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('cursos')->insert([
            ['nombre_curso' => 'Matemática', 'codigo_curso' => 'MAT-SEC', 'descripcion' => 'Curso de Matemática para secundaria'],
            ['nombre_curso' => 'Comunicación', 'codigo_curso' => 'COM-SEC', 'descripcion' => 'Curso de Comunicación y Lengua'],
            ['nombre_curso' => 'Ciencia y Tecnología', 'codigo_curso' => 'CYT-SEC', 'descripcion' => 'Curso de Ciencias'],
            ['nombre_curso' => 'Ciencias Sociales', 'codigo_curso' => 'CCS-SEC', 'descripcion' => 'Historia, Geografía y Economía'],
            ['nombre_curso' => 'Inglés', 'codigo_curso' => 'ING-SEC', 'descripcion' => 'Idioma Inglés'],
            ['nombre_curso' => 'Educación Física', 'codigo_curso' => 'EDF-SEC', 'descripcion' => 'Educación Física y Deportes'],
            ['nombre_curso' => 'Arte y Cultura', 'codigo_curso' => 'ART-SEC', 'descripcion' => 'Educación Artística'],
            ['nombre_curso' => 'Educación para el Trabajo', 'codigo_curso' => 'EPT-SEC', 'descripcion' => 'Educación Técnica'],
            ['nombre_curso' => 'Educación Religiosa', 'codigo_curso' => 'REL-SEC', 'descripcion' => 'Educación en Valores'],
            ['nombre_curso' => 'Tutoría', 'codigo_curso' => 'TUT-SEC', 'descripcion' => 'Tutoría y Orientación'],
        ]);
    }
}
