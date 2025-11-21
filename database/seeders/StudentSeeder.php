<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Student::create([
            'type_student_id' => 1,
            'degree_id' => 1,
            'section_id' => 1,
            'dni' => '87654321',
            'name' => 'Juan',
            'last_name' => 'Carlos',
            'phone' => '987654321',
        ]);
    }
}
