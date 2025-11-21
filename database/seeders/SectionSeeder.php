<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Section;

class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Section::create([
            'name' => 'A',
        ]);
        Section::create([
            'name' => 'B',
        ]);
        Section::create([
            'name' => 'C',
        ]);
        Section::create([
            'name' => 'D',
        ]);
        Section::create([
            'name' => 'E',
        ]);
    }
}
