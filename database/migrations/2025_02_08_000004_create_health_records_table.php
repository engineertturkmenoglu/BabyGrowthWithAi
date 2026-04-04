<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('health_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('baby_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['vaccination', 'doctor_visit', 'medication', 'temperature', 'illness']);
            $table->string('title');
            $table->text('description')->nullable();
            $table->dateTime('recorded_at');
            $table->decimal('value', 5, 1)->nullable(); // temperature value, etc.
            $table->string('unit')->nullable(); // °C, mg, ml, etc.
            $table->date('next_date')->nullable(); // next appointment / next dose
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['baby_id', 'type']);
            $table->index(['baby_id', 'recorded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_records');
    }
};
