<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diaper_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('baby_id')->constrained()->cascadeOnDelete();
            $table->dateTime('changed_at');
            $table->enum('type', ['wet', 'dirty', 'both', 'dry'])->default('wet');
            $table->string('color')->nullable(); // yellow, green, brown, black etc.
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['baby_id', 'changed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diaper_records');
    }
};
