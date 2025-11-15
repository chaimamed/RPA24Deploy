<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // DEVICES
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_user_id')->constrained('users')->cascadeOnDelete();

            $table->string('machine_name')->nullable();
            $table->string('display_name')->nullable(); // merged
            $table->string('os_version')->nullable();
            $table->string('app_version')->nullable();

            $table->string('fingerprint', 191)->nullable(); // merged
            $table->string('cpu_hash', 191)->nullable();
            $table->string('macs_hash', 191)->nullable();
            $table->string('primary_mac', 64)->nullable(); // merged

            $table->json('extra')->nullable();
            $table->timestamps();

            $table->index('owner_user_id');
            $table->index('fingerprint');
            $table->index('cpu_hash');
            $table->index('macs_hash');
            $table->index('primary_mac');
            $table->index(['owner_user_id','fingerprint']);
            $table->index(['owner_user_id','cpu_hash','macs_hash']);
        });

    }

    public function down(): void {
        Schema::dropIfExists('devices');
    }
};