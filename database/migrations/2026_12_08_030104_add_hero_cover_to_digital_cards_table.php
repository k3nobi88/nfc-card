<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('digital_cards', function (Blueprint $table) {
            $table->string('hero_cover')
                ->nullable()
                ->after('profile_photo');
        });
    }

    public function down(): void
    {
        Schema::table('digital_cards', function (Blueprint $table) {
            $table->dropColumn('hero_cover');
        });
    }
};
