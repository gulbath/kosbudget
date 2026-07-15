<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recurring_transaction_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recurring_transaction_id')->constrained()->cascadeOnDelete();
            $table->string('transaction_type'); // 'Income' or 'Expense'
            $table->unsignedBigInteger('reference_id')->nullable(); // ID from Income/Expense
            $table->dateTime('executed_at');
            $table->enum('status', ['success', 'failed'])->index();
            $table->text('message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recurring_transaction_logs');
    }
};
