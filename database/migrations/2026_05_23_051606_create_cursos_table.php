<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cursos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->integer('creditos')->default(4);
            $table->integer('cupo_maximo')->default(30);
            $table->enum('modalidad', [
                'presencial',
                'virtual',
                'hibrido',
            ])->default('presencial');
            $table->enum('estado', [
                'activo',
                'inactivo',
                'cancelado',
            ])->default('activo');
            $table->foreignId('catedratico_id')
                ->constrained('catedraticos')
                ->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cursos');
    }
};