<?php

namespace Database\Seeders;

use App\Models\Inmueble;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InmuebleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Inmueble::create([
            "metros"=>150,
            "num_catastro"=>"9872023VH5797S0001WX",
            "direccion"=>"Calle Perico",
            "tipo"=>"piso",
            "precio"=>150000,
            "fecha_construccion"=>now(),
            "caracteristicas"=>"{}"
        ]);

        Inmueble::factory(75)->create();
    }
}
