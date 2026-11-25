
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_refunds', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('customer_payment_id')
                ->unique()
                ->constrained('customer_payments')
                ->restrictOnDelete();

            $table->foreignUuid('customer_subscription_id')
                ->constrained('customer_subscriptions')
                ->restrictOnDelete();

            $table->decimal('amount', 10, 2);
            $table->date('refund_date');
            $table->string('refund_method');
            $table->string('transaction_reference')->nullable();
            $table->text('reason');
            $table->text('remarks')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_refunds');
    }
};
