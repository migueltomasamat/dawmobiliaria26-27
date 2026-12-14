<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('inmuebles', function (Blueprint $table) {
            $table->id();
            $table->integer('metros',false,true);
            $table->string('num_catastro',20)->unique();
            $table->string('direccion');
            $table->enum('tipo',['piso','garaje','chalet','adosado','parcela','campo','nave','local']);
            $table->float('precio',2);
            $table->date('fecha_construccion');
            $table->json('caracteristicas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inmuebles');
    }
};
