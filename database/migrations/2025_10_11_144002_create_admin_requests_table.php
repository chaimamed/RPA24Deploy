<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('admin_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // requester
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();

            $table->string('type');   // buy_license|buy_slots|extend_license|renew_license
            $table->string('status')->default('pending');

            $table->json('payload')->nullable();

            $table->timestamp('decided_at')->nullable();
            $table->foreignId('decided_by_admin_id')->nullable()->constrained('users')->nullOnDelete(); // merged/standardized
            $table->timestamp('canceled_at')->nullable();

            $table->timestamps();

            $table->index(['product_id','type','status']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('admin_requests');
    }
};