<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pc_change_requests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('slot_id')->constrained()->cascadeOnDelete();
            $t->foreignId('requester_user_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('owner_user_id')->constrained('users')->cascadeOnDelete();

            $t->enum('status', ['pending','approved','rejected','auto_approved'])->default('pending');
            $t->unsignedInteger('previous_changes')->default(0);

            $t->string('old_device_name')->nullable();
            $t->string('old_primary_mac')->nullable();
            $t->string('old_fingerprint')->nullable();
            $t->text('note')->nullable();

            // merged decision fields
            $t->foreignId('decider_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('decided_at')->nullable();
            $t->text('decision_reason')->nullable();

            $t->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('pc_change_requests');
    }
};