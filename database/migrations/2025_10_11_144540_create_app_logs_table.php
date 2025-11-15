<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('app_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('level', 20)->default('info'); // info|warning|error
            $table->string('action', 100);                // e.g. "admin.approve", "share.approve"
            $table->string('message', 500)->nullable();
            $table->json('context')->nullable();          // arbitrary payload
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('app_logs');
    }
};