<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kiosk_questions', function (Blueprint $table) {
            $table->id();
            $table->text('question_text');
            $table->string('option_a');
            $table->string('option_b');
            $table->string('option_c');
            $table->string('option_d');
            $table->string('correct_option', 1); // A, B, C, D
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('kiosk_attempts', function (Blueprint $table) {
            $table->id();
            $table->string('attempt_token', 64)->unique();
            $table->string('participant_name');
            $table->string('participant_phone', 32);
            $table->string('participant_place')->nullable();
            $table->string('status', 20)->default('in_progress'); // in_progress, completed
            $table->timestamp('started_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->unsignedBigInteger('started_at_ms');
            $table->unsignedBigInteger('submitted_at_ms')->nullable();
            $table->unsignedInteger('duration_ms')->nullable();
            $table->unsignedSmallInteger('score')->default(0);
            $table->unsignedTinyInteger('correct_count')->default(0);
            $table->json('question_ids');
            $table->json('answers')->nullable();
            $table->timestamps();

            $table->index(['status', 'score', 'duration_ms', 'id'], 'kiosk_leaderboard_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kiosk_attempts');
        Schema::dropIfExists('kiosk_questions');
    }
};
