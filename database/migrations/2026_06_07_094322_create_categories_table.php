<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sukuriama kategorijų lentelė.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();

            // Kategorijos pavadinimas (pvz. Maistas, Kuras, Alga)
            $table->string('name');

            // Tipas: pajamos arba išlaidos
            $table->enum('type', ['income', 'expense']);

            $table->timestamps();
        });
    }

    /**
     * Ištrinama kategorijų lentelė.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};