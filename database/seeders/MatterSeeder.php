<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Matter;

class MatterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Matter::create([
            'name' => 'Matemáticas',
        ]);
        Matter::create([
            'name' => 'Comunicación',
        ]);
    }
}
