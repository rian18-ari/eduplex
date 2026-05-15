<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payrolls', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuidMorphs('payrollable'); // Teacher or Staff
            $table->string('month'); // e.g., "2026-05"
            $table->decimal('basic_salary', 12, 2);
            $table->decimal('allowance', 12, 2);
            $table->decimal('deduction', 12, 2)->default(0);
            $table->decimal('net_salary', 12, 2);
            $table->enum('status', ['Pending', 'Paid'])->default('Pending');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            
            $table->unique(['payrollable_id', 'payrollable_type', 'month'], 'payroll_unique_month');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
