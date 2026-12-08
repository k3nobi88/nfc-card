<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('digital_cards', function (Blueprint $table) {

            // Mobile cover adjustment
            $table->unsignedTinyInteger('hero_cover_mobile_x')
                ->default(50);

            $table->unsignedTinyInteger('hero_cover_mobile_y')
                ->default(50);

            $table->decimal('hero_cover_mobile_zoom', 4, 2)
                ->default(1.00);

            // Desktop cover adjustment
            $table->unsignedTinyInteger('hero_cover_desktop_x')
                ->default(50);

            $table->unsignedTinyInteger('hero_cover_desktop_y')
                ->default(50);

            $table->decimal('hero_cover_desktop_zoom', 4, 2)
                ->default(1.00);
        });
    }

    public function down(): void
    {
        Schema::table('digital_cards', function (Blueprint $table) {
            $table->dropColumn([
                'hero_cover_mobile_x',
                'hero_cover_mobile_y',
                'hero_cover_mobile_zoom',
                'hero_cover_desktop_x',
                'hero_cover_desktop_y',
                'hero_cover_desktop_zoom',
            ]);
        });
    }
};
