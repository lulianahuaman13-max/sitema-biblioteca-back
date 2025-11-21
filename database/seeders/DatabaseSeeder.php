<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            SettingSeeder::class,
            RoleSeeder::class,
            UserSeeder::class,
            AuthorSeeder::class,
            EditorialSeeder::class,
            DegreeSeeder::class,
            SectionSeeder::class,
            TypeStudentSeeder::class,
            StudentSeeder::class,
            MatterSeeder::class,
            BookSeeder::class,
        ]);
    }
}
