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
        Schema::create('procesos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('reportes')->onDelete('cascade');
            $table->enum('tipo', ['llenado', 'lavado', 'vaciado']);
            $table->foreignId('user_id')->nullable(); // quién lo ejecutó
            $table->string('organismo')->nullable()->default('SACMEX'); // sacmex, trasagua, etc.
            $table->string('placa_pipa')->nullable();
            $table->integer('metros_manguera')->nullable();
            $table->timestamp('fecha_hora_asignacion')->nullable();
            $table->timestamp('fecha_hora_finalizacion')->nullable();
            $table->enum('estado', ['pendiente', 'en_proceso', 'completado', 'incompleto'])->default('pendiente'); 
            $table->boolean('completado')->default(false);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('procesos');
    }
};
