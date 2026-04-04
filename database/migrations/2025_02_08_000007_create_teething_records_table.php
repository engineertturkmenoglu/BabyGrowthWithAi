<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teething_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('baby_id')->constrained()->cascadeOnDelete();
            $table->string('position'); // e.g. lower_central_right
            $table->string('tooth_name'); // e.g. Alt Orta Kesici (Sag)
            $table->date('noticed_at'); // When first noticed
            $table->date('erupted_at')->nullable(); // When fully erupted
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['baby_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teething_records');
    }
};
