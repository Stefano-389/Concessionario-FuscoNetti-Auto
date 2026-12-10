<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cars', function (Blueprint $table) {

            $table->boolean('price_rating_visible')
                ->default(false);

            $table->json('price_rating_ranges')
                ->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {

            $table->dropColumn([
                'price_rating_visible',
                'price_rating_ranges'
            ]);

        });
    }
};