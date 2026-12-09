<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cars', function (Blueprint $table) {

            $table->date('registration_date')->nullable();
            $table->integer('engine_capacity')->nullable();
            $table->integer('power_kw')->nullable();
            $table->string('euro_class')->nullable();
            $table->string('body_type')->nullable();
            $table->integer('doors')->nullable();
            $table->integer('seats')->nullable();
            $table->integer('owners')->nullable();
            $table->integer('warranty_months')->nullable();
            $table->string('drive_type')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {

            $table->dropColumn([
                'registration_date',
                'engine_capacity',
                'power_kw',
                'euro_class',
                'body_type',
                'doors',
                'seats',
                'owners',
                'warranty_months',
                'drive_type'
            ]);

        });
    }
};