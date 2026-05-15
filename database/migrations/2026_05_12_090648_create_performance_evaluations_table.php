<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_evaluations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete(); // The employee being evaluated
            $table->foreignUuid('evaluator_id')->constrained('users')->cascadeOnDelete();
            $table->integer('year');
            $table->decimal('score', 5, 2);
            $table->text('comments')->nullable();
            $table->json('details')->nullable(); // For detailed criteria breakdown
            $table->timestamps();
            
            $table->unique(['user_id', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_evaluations');
    }
};
