<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('slots', function (Blueprint $table) {
            $table->id();

            $table->foreignId('license_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pack_id')->constrained()->cascadeOnDelete();

            $table->foreignId('owner_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assignee_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('device_id')->nullable()->constrained('devices')->nullOnDelete();

            // (device_id is added later inside devices migration to avoid FK ordering issues)
            $table->string('status')->default('free'); // free|assigned|active|blocked
            $table->timestamp('activated_at')->nullable();
            $table->timestamp('blocked_at')->nullable();
            $table->string('blocked_prev_status')->nullable(); // merged in

            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('slots');
    }
};