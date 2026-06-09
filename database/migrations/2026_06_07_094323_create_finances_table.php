<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sukuriu finansų lentelę.
     */
    public function up(): void
    {
        Schema::create('finances', function (Blueprint $table) {
            $table->id();

            // Pririšu įrašą prie vartotojo
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Pajamos arba išlaidos
            $table->enum('type', ['income', 'expense']);

            // Kategorijos ID (foreign key)
            $table->foreignId('category_id')->constrained()->onDelete('cascade');

            // Suma eurais
            $table->decimal('amount', 10, 2);

            // Įrašo data
            $table->date('date');

            // Papildoma pastaba
            $table->text('note')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Ištrinu finansų lentelę.
     */
    public function down(): void
    {
        Schema::dropIfExists('finances');
    }
};