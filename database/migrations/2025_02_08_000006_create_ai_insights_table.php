<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_insights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('baby_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('conversation_id')->nullable()->constrained('ai_conversations')->nullOnDelete();
            $table->string('category'); // sleep, feeding, health, development, behavior, crying, growth, general
            $table->string('subcategory')->nullable(); // night_waking, nap_refusal, teething, colic, etc.
            $table->text('question_summary'); // Short summary of what was asked
            $table->text('ai_recommendation')->nullable(); // Key recommendation from AI
            $table->json('tags')->nullable(); // ['uyku', 'gece_uyanmasi', '4_ay_regresyonu']
            $table->tinyInteger('concern_level')->default(1); // 1=info, 2=mild_concern, 3=moderate, 4=needs_attention, 5=urgent
            $table->timestamps();

            $table->index(['baby_id', 'category']);
            $table->index(['baby_id', 'created_at']);
            $table->index(['baby_id', 'concern_level']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_insights');
    }
};
