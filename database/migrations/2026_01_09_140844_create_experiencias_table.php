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
        Schema::create('experiencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cv_id')->constrained()->onDelete('cascade');
            $table->enum('tipo', ['general', 'especifica']);
            $table->string('cargo');
            $table->string('institucion');
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->string('duracion')->nullable();
            $table->text('descripcion')->nullable();
            $table->string('folio')->nullable();
            $table->integer('orden')->default(0);
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experiencias');
    }
};
