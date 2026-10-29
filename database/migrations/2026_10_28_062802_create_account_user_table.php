<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('account_user', function (Blueprint $table) {
            $table->id();

            // Account this user belongs to
            $table->foreignId('account_id')
                ->constrained('accounts')
                ->cascadeOnDelete();

            // User who belongs to the account
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Account-level role: owner, admin or employee
            $table->string('role', 20)->default('employee');

            $table->timestamps();

            // Prevent duplicate membership
            $table->unique(['account_id', 'user_id']);

            // Optimize membership and role queries
            $table->index(['user_id', 'role']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_user');
    }
};
