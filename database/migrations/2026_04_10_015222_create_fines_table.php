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
        Schema::create('fines', function (Blueprint $table) {
            $table->id(); // PK
            $table->foreignId('loan_id')
                  ->constrained('loans') // FK -> loans
                  ->cascadeOnDelete(); // CASCADE on delete
            $table->decimal('amount', 8, 2); // Requerido decimal(8,2)
            $table->string('reason', 255); // Requerido string(255)
            $table->enum('status', ['pending', 'paid'])->default('pending'); // Enum con default
            $table->date('paid_at')->nullable(); // Fecha Nullable
            $table->timestamps(); // Auto: created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fines');
    }
};