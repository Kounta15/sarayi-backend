<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Domains\Payment\Enums\PaymentStatus;

return new class extends Migration {
  public function up(): void {
    Schema::create('payments', function(Blueprint $t){
      $t->id();
      $t->foreignId('order_id')->constrained()->cascadeOnDelete();
      $t->string('provider'); // cash, card, wave, orange, stripe, etc.
      $t->string('status')->default(PaymentStatus::PENDING->value);
      $t->decimal('amount',10,2);
      $t->string('provider_ref')->nullable();
      $t->jsonb('payload')->nullable(); // webhook/raw
      $t->timestamps();
    });
  }
  public function down(): void { Schema::dropIfExists('payments'); }
};
