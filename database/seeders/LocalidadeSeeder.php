<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Estado;
use App\Models\Municipio;

class LocalidadeSeeder extends Seeder
{
    public function run(): void
    {
        // Cria o Estado
        $df = Estado::create(['nome' => 'Distrito Federal', 'sigla' => 'DF']);

        // Cria os Municípios vinculados ao DF
        Municipio::create(['nome' => 'Águas Claras', 'estado_id' => $df->id]);
        Municipio::create(['nome' => 'Arniqueiras', 'estado_id' => $df->id]);
        Municipio::create(['nome' => 'Taguatinga', 'estado_id' => $df->id]);
        
        // Exemplo de SP
        $sp = Estado::create(['nome' => 'São Paulo', 'sigla' => 'SP']);
        Municipio::create(['nome' => 'São Paulo', 'estado_id' => $sp->id]);
    }
}