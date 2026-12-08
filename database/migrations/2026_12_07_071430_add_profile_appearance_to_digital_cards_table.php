<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('digital_cards', function (Blueprint $table) {
            $table->string('profile_layout', 32)->default('classic');
            $table->string('profile_style', 16)->default('gradient');
            $table->string('custom_primary_color', 7)->nullable();
            $table->string('custom_secondary_color', 7)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('digital_cards', function (Blueprint $table) {
            $table->dropColumn([
                'profile_layout',
                'profile_style',
                'custom_primary_color',
                'custom_secondary_color',
            ]);
        });
    }
};
