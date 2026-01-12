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
        Schema::create('personas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_completo');
            $table->string('lugar_nacimiento');
            $table->date('fecha_nacimiento');
            $table->string('nacionalidad');
            $table->string('documento_identidad');
            $table->string('direccion');
            $table->string('zona')->nullable();
            $table->string('telefono');
            $table->string('nit')->nullable();
            $table->string('email');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas');
    }
};
