<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('license_scheduled_changes', function(Blueprint $t){
      $t->id();
      $t->foreignId('license_id')->constrained()->cascadeOnDelete();
      $t->timestamp('apply_at')->index();
      $t->json('payload'); // months, pack_quantities, total_paid_dzd, delete_slot_ids, source_request
      $t->timestamp('applied_at')->nullable();
      $t->timestamps();
    });
  }
  public function down(): void {
    Schema::dropIfExists('license_scheduled_changes');
  }
};