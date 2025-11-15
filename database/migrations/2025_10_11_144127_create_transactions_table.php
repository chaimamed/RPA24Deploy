<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('transactions', function (Blueprint $t) {
            $t->id();

            // Nullable so "expense" rows don't require related entities
            $t->foreignId('client_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('pack_id')->nullable()->constrained()->nullOnDelete();

            $t->enum('type', ['income','expense']);

            $t->unsignedInteger('quantity')->nullable();
            $t->unsignedBigInteger('unit_price_monthly_dzd')->nullable();
            $t->unsignedBigInteger('unit_price_daily_dzd')->nullable();
            $t->unsignedInteger('duration_months')->nullable();
            $t->unsignedInteger('duration_days')->nullable();

            $t->unsignedBigInteger('total_amount')->default(0);

            $t->string('expense_category')->nullable();
            $t->text('description')->nullable();
            $t->timestamp('transaction_date')->index();

            $t->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('transactions');
    }
};