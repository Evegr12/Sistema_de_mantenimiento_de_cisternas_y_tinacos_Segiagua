<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('reportes', function (Blueprint $table) {
            $table->id();
            $table->string('organismo')->default('SACMEX');
            $table->string('nombre_solicitante');
            $table->string('num_cel', 20);
            $table->string('nombre_1ercontacto')->nullable();
            $table->string('num_cel_1ercontacto', 20)->nullable();
            $table->string('nombre_2docontacto')->nullable();
            $table->string('num_cel_2docontacto', 20)->nullable();

            //Dirección
            $table->string('tipo_lugar');
            $table->string('alcaldia');
            $table->string('colonia');
            $table->string('codigo_postal', 10);
            $table->string('calle');
            $table->string('num_ext');
            $table->string('num_int')->nullable();
            
            // Info de sisternas/tinacos
            $table->integer('num_tinacos')->default(0);
            $table->integer('capacidad_tinacos')->default(0);
            $table->integer('num_cisternas')->default(0);
            $table->string('capacidad_cisternas')->default(0);
            $table->boolean('extraccion');
            $table->boolean('lavado');
            $table->boolean('llenado');
            $table->enum('estatus', ['pendiente', 'en_proceso', 'completado', 'incompleto'])->default('pendiente');
            $table->text('descripcion')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); //capturista
            $table->foreignId('completado_por')->nullable()->constrained('users')->nullOnDelete(); // Usuario que lo completó
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::dropIfExists('reportes');
    }

};
