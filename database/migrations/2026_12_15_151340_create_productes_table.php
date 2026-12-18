<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productes', function (Blueprint $table) {
            $table->id();
            $table->string('sku', 12)
                ->unique();
            $table->string('nom', 100);
            $table->enum('plataforma', ['NES', 'SNES', 'MEGADRIVE', 'GAMEBOY', 'N64', 'PLAYSTATION ']);
            $table->decimal('preu_venda', 8, 2);
            $table->foreignId('categoria_id')
                ->nullable()
                ->constrained('categories');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productes');
    }
};
