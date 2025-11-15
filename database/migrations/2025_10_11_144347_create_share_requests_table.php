<?php

use App\Enums\RequestStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('share_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requester_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('share_key_id')->constrained()->cascadeOnDelete();

            $table->string('status')->default(RequestStatus::Pending->value);
            $table->timestamp('decided_at')->nullable();
            $table->foreignId('decided_by_owner')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['share_key_id','status']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('share_requests');
    }
};