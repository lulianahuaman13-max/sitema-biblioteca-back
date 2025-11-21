<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Book::create([
            'matter_id' => 2,
            'author_id' => 1,
            'editorial_id' => 1,
            'name' => 'Razonamiento Matemático Vital',
            'quantity' => 10,
            'year_publication' => '2022',
            'page_number' => 300,
            'description' => 'Este libro está diseñado para ayudar a los estudiantes de secundaria a desarrollar habilidades en razonamiento matemático. Cubre una amplia gama de temas, incluyendo aritmética, álgebra y geometría, con un enfoque en la resolución de problemas y la aplicación práctica de conceptos matemáticos. Cada capítulo incluye ejemplos desarrollados, ejercicios resueltos y problemas propuestos para reforzar el aprendizaje.',
            'image' => '/images/book/razo-matematica.png',
        ]);
    }
}
