<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Degree;

class DegreeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Degree::create([
            'name' => 'Primer Grado',
            'abbreviation' => '1',
        ]);
        Degree::create([
            'name' => 'Segundo Grado',
            'abbreviation' => '2',
        ]);
        Degree::create([
            'name' => 'Tercer Grado',
            'abbreviation' => '3',
        ]);
        Degree::create([
            'name' => 'Cuarto Grado',
            'abbreviation' => '4',
        ]);
        Degree::create([
            'name' => 'Quinto Grado',
            'abbreviation' => '5',
        ]);
        Degree::create([
            'name' => 'Sexto Grado',
            'abbreviation' => '6',
        ]);

        Degree::create([
            'name' => 'Primer Grado de Secundaria',
            'abbreviation' => '1',
        ]);
        Degree::create([
            'name' => 'Segundo Grado de Secundaria',
            'abbreviation' => '2',
        ]);
        Degree::create([
            'name' => 'Tercer Grado de Secundaria',
            'abbreviation' => '3',
        ]);
        Degree::create([
            'name' => 'Cuarto Grado de Secundaria',
            'abbreviation' => '4',
        ]);
        Degree::create([
            'name' => 'Quinto Grado de Secundaria',
            'abbreviation' => '5',
        ]);
    }
}
