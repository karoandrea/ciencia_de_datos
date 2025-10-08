<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('roles')->insert([
            ['nombre_rol' => 'Administrador', 'descripcion' => 'Acceso completo al sistema'],
            ['nombre_rol' => 'Docente', 'descripcion' => 'Puede gestionar calificaciones y asistencia'],
            ['nombre_rol' => 'Estudiante', 'descripcion' => 'Acceso a su información académica y recursos'],
        ]);
    }
}
