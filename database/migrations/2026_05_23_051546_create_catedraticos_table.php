<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catedraticos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->string('nombres');
            $table->string('apellidos');
            $table->string('email')->unique();
            $table->string('telefono')->nullable();
            $table->string('especialidad');
            $table->enum('titulo', [
                'Licenciado',
                'Ingeniero',
                'Doctor',
                'Maestro',
                'Arquitecto',
            ])->default('Licenciado');
            $table->enum('estado', [
                'activo',
                'inactivo',
                'jubilado',
            ])->default('activo');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catedraticos');
    }
};