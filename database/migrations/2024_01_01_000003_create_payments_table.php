<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->string('billing_month', 20); // Format: YYYY-MM
            $table->enum('status', ['pending', 'paid'])->default('pending');
            $table->string('transaction_id')->nullable();
            $table->date('payment_date')->nullable();
            $table->timestamps();
            
            // Ensure unique payment per student per month
            $table->unique(['student_id', 'billing_month']);
            
            // Index for better query performance
            $table->index(['status', 'billing_month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
