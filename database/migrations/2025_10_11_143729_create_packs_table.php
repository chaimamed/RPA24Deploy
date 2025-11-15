<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('packs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedInteger('price_monthly_dzd')->default(0); // merged in
            $table->string('slug');
            $table->timestamps();

            $table->unique(['product_id','slug']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('packs');
    }
};