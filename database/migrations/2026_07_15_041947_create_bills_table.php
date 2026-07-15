<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('bills');
        Schema::create('bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('wallet_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->enum('type', ['bill', 'subscription'])->default('bill');
            $table->decimal('amount', 15, 2);
            $table->enum('billing_cycle', ['weekly', 'monthly', 'quarterly', 'yearly'])->default('monthly');
            $table->date('due_date');
            $table->integer('reminder_days')->default(7);
            $table->boolean('auto_create_expense')->default(true);
            $table->boolean('auto_pay')->default(false);
            $table->enum('status', ['active', 'paused', 'completed', 'cancelled'])->default('active');
            $table->date('last_paid_at')->nullable();
            $table->date('next_due_date');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
