<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_versions', function (Blueprint $table) {
            $table->id();
            $table->string('version'); // e.g., "5.0.0.0"
            $table->string('app_name'); // e.g., "RPA24Integrator"
            $table->text('changelog'); // JSON array of changes
            $table->string('file_path'); // relative path in storage
            $table->unsignedBigInteger('file_size')->nullable(); // bytes
            $table->timestamp('released_at');
            $table->boolean('is_stable')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_versions');
    }
};