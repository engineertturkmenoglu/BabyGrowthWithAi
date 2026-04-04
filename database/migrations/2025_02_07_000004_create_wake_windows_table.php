<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wake_windows', function (Blueprint $table) {
            $table->id();
            $table->integer('min_age_weeks');
            $table->integer('max_age_weeks');
            $table->integer('nap_count');
            $table->json('windows_minutes');
            $table->integer('total_day_sleep_minutes');
            $table->integer('total_night_sleep_minutes');
            $table->string('label')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wake_windows');
    }
};
