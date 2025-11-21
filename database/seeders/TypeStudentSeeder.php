<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TypeStudent;

class TypeStudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TypeStudent::create([
            'name' => 'Estudiante',
        ]);

        TypeStudent::create([
            'name' => 'Docente',
        ]);

        TypeStudent::create([
            'name' => 'Externo',
        ]);
    }
}
