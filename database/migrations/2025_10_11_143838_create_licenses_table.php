<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('licenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();

            $table->string('license_no')->unique();
            $table->date('start_date');
            $table->date('end_date');

            $table->unsignedBigInteger('total_paid_dzd')->default(0); // merged in
            $table->string('status')->default('active'); // active|expired|blocked (blocked only if user blocked)

            $table->timestamps();
            $table->unique(['user_id','product_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('licenses');
    }
};