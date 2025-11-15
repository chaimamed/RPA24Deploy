<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('share_keys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pack_id')->constrained()->cascadeOnDelete();

            $table->string('token_hash');
            $table->text('token_plain')->nullable();      // merged in
            $table->text('token_encrypted')->nullable();  // merged in

            $table->unsignedInteger('max_uses')->nullable(); // null = unlimited
            $table->unsignedInteger('uses_count')->default(0);

            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();

            $table->unique(['owner_user_id','product_id','pack_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('share_keys');
    }
};