<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kiosk_attempts', function (Blueprint $table) {
            $table->index(['status', 'participant_phone'], 'kiosk_attempts_status_phone_idx');
        });
    }

    public function down(): void
    {
        Schema::table('kiosk_attempts', function (Blueprint $table) {
            $table->dropIndex('kiosk_attempts_status_phone_idx');
        });
    }
};
