<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'role_id' => 1,
            'name' => 'Administrador',
            'user' => 'admin',
            'password' => bcrypt('admin12345'),
        ]);

        User::create([
            'role_id' => 2,
            'name' => 'Bibliotecario',
            'user' => 'bibliotecario',
            'password' => bcrypt('bibliotecario'),
        ]);
    }
}
