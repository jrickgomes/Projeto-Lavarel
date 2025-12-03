<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Filme;

class FilmeSeeder extends Seeder
{
    public function run(): void
    {
        Filme::create([
            'titulo'=>'Interestelar',
            'diretor'=>'Christopher Nolan',
            'ano'=>2014,
            'genero'=>'Ficção Científica',
            'classificacao'=>'12',
        ]);

        Filme::create([
            'titulo'=>'Jogador Nº1',
            'diretor'=>'Steven Spielberg',
            'ano'=>2018,
            'genero'=>'Ação/Aventura',
            'classificacao'=>'12',
        ]);

        Filme::create([
            'titulo'=>'Matrix',
            'diretor'=>'Wachowskis',
            'ano'=>1999,
            'genero'=>'Ação/Ficção Científica',
            'classificacao'=>'14',
        ]);
    }
}
