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
        Schema::create('book_reviews', function (Blueprint $table) {
            $table->id(); // PK
            $table->foreignId('book_id')
                  ->constrained('books') // FK -> books
                  ->cascadeOnDelete(); // CASCADE on delete
            $table->foreignId('member_id')
                  ->constrained('members') // FK -> members
                  ->cascadeOnDelete(); // CASCADE on delete
            $table->unsignedTinyInteger('rating'); // Requerido (1-5)
            $table->text('comment')->nullable(); // Texto Nullable
            $table->timestamps(); // Auto: created_at y updated_at

            /**
             * Restricción adicional: Índice único compuesto para que 
             * cada miembro solo deje una reseña por libro
             */
            $table->unique(['book_id', 'member_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_reviews');
    }
};