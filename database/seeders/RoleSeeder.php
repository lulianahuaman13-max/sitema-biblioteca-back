<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Role::create([
            'name' => 'Administrador',
            'permissions' => 'Basic,Prestamos,Estudiantes,Libros,Usuario,Reportes,Configuración/Institución,Configuración/Estantes,Configuración/Autores,Configuración/Editoriales,Configuración/Grados,Configuración/Secciones',
        ]);

        Role::create([
            'name' => 'Bibliotecario',
            'permissions' => 'Basic,Prestamos,Estudiantes,Libros,Reportes',
        ]);

    }
}
