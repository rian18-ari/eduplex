<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uks_visit_medicine', function (Blueprint $table) {
            $table->foreignUuid('uks_visit_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('medicine_id')->constrained()->cascadeOnDelete();
            $table->integer('quantity');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uks_visit_medicine');
    }
};
