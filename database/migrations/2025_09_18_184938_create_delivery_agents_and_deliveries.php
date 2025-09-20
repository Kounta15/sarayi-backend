<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Domains\Delivery\Enums\DeliveryStatus;

return new class extends Migration {
  public function up(): void {
    Schema::create('delivery_agents', function(Blueprint $t){
      $t->id();
      $t->foreignId('user_id')->constrained()->cascadeOnDelete();
      $t->string('vehicle_type')->default('bike'); // bike/scooter/car
      $t->boolean('active')->default(true);
      $t->timestamps();
    });
    Schema::create('deliveries', function(Blueprint $t){
      $t->id();
      $t->foreignId('order_id')->constrained()->cascadeOnDelete();
      $t->foreignId('delivery_agent_id')->nullable()->constrained()->nullOnDelete();
      $t->string('status')->default(DeliveryStatus::ASSIGNED->value);
      $t->timestamp('eta')->nullable();
      $t->timestamp('picked_at')->nullable();
      $t->timestamp('delivered_at')->nullable();
      $t->timestamps();
    });
  }
  public function down(): void { Schema::dropIfExists('deliveries'); Schema::dropIfExists('delivery_agents'); }
};
