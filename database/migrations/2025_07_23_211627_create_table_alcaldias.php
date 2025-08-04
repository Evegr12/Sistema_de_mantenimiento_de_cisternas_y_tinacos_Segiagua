<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('alcaldias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        DB::table('alcaldias')->insert([
            ['nombre' => 'Álvaro Obregón'],
            ['nombre' => 'Azcapotzalco'],
            ['nombre' => 'Benito Juárez'],
            ['nombre' => 'Coyoacán'],
            ['nombre' => 'Cuajimalpa de Morelos'],
            ['nombre' => 'Cuauhtémoc'],
            ['nombre' => 'Gustavo A. Madero'],
            ['nombre' => 'Iztacalco'],
            ['nombre' => 'Iztapalapa'],
            ['nombre' => 'La Magdalena Contreras'],
            ['nombre' => 'Miguel Hidalgo'],
            ['nombre' => 'Milpa Alta'],
            ['nombre' => 'Tláhuac'],
            ['nombre' => 'Tlalpan'],
            ['nombre' => 'Venustiano Carranza'],
            ['nombre' => 'Xochimilco'],
        ]);

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alcaldias');
    }
};
