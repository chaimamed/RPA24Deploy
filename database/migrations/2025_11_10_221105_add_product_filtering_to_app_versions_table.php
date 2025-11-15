<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('app_versions', function (Blueprint $table) {
            $table->index('app_name');
            $table->string('product_display_name')->nullable()->after('app_name');
            $table->text('product_description')->nullable()->after('product_display_name');
        });
    }

    public function down(): void
    {
        Schema::table('app_versions', function (Blueprint $table) {
            $table->dropIndex(['app_name']);
            $table->dropColumn(['product_display_name', 'product_description']);
        });
    }
};