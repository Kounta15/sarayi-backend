<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Domains\Orders\Enums\OrderStatus;

return new class extends Migration {
    public function up(): void
    {
        // ------------------- ORDERS -------------------
        Schema::create('orders', function (Blueprint $t) {
            $t->uuid('id')->primary(); // ✅ UUID

            // FK vers users (UUID)
            $t->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();

            // FK vers addresses (UUID)
            $t->foreignUuid('address_id')->nullable()->constrained('addresses')->nullOnDelete();

            $t->string('code')->unique(); // ex: ORD-2025-00001
            $t->decimal('subtotal', 10, 2)->default(0);
            $t->decimal('delivery_fee', 10, 2)->default(0);
            $t->decimal('discount_total', 10, 2)->default(0);
            $t->decimal('total', 10, 2)->default(0);

            $t->string('status')->default(OrderStatus::PENDING->value);
            $t->timestamp('confirmed_at')->nullable();
            $t->timestamp('delivered_at')->nullable();

            $t->timestamps();
        });

        // ----------------- ORDER ITEMS ----------------
        Schema::create('order_items', function (Blueprint $t) {
            $t->uuid('id')->primary(); // ✅ UUID

            // FK vers orders (UUID)
            $t->foreignUuid('order_id')->constrained('orders')->cascadeOnDelete();

            // ⚠️ Choisis selon le type d'ID de products :
            // Si products.id est UUID (recommandé, cohérent avec le reste) :
            $t->foreignUuid('product_id')->constrained('products')->restrictOnDelete();
            // Si au contraire products.id est BIGINT, remplace la ligne ci-dessus par :
            // $t->foreignId('product_id')->constrained('products')->restrictOnDelete();

            $t->unsignedInteger('quantity');
            $t->decimal('unit_price', 10, 2);
            $t->decimal('line_total', 10, 2);
            $t->jsonb('selected_options')->nullable();

            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
