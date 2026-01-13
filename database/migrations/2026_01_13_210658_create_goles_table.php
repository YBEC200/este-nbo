<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('goles', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('partido_id');
            // SIN foreign key

            $table->unsignedBigInteger('jugador_id');
            // SIN foreign key

            $table->string('equipo'); // LOCAL | VISITANTE
            $table->unsignedSmallInteger('minuto');
            $table->timestamp('occurred_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('goles');
    }
};
