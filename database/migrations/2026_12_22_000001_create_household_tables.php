<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('households', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('name', 80);
            $table->timestamps();
        });
        Schema::create('household_user', function (Blueprint $table) {
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->primary(['household_id', 'user_id']);
        });
        Schema::create('movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 10);
            $table->string('category', 40);
            $table->string('description', 120);
            $table->unsignedBigInteger('amount_cents');
            $table->date('occurred_on');
            $table->timestamps();
            $table->index(['household_id', 'occurred_on']);
        });
        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->string('month', 7);
            $table->unsignedBigInteger('amount_cents');
            $table->timestamps();
            $table->unique(['household_id', 'month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budgets');
        Schema::dropIfExists('movements');
        Schema::dropIfExists('household_user');
        Schema::dropIfExists('households');
    }
};
