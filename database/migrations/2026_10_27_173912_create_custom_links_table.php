<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_links', function (Blueprint $table) {
            $table->id();

            $table->foreignId('digital_card_id')
                ->constrained('digital_cards')
                ->cascadeOnDelete();

            $table->string('title', 150);
            $table->string('description', 255)->nullable();
            $table->text('url');

            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['digital_card_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_links');
    }
};
