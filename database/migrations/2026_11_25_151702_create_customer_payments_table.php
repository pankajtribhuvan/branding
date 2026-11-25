
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_payments', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('customer_id')
                ->constrained('customers')
                ->restrictOnDelete();

            $table->foreignUuid('plan_id')
                ->constrained('plans')
                ->restrictOnDelete();

            $table->decimal('payment', 10, 2);

            $table->date('payment_date')->nullable();

            $table->date('start_date');
            $table->date('end_date');

            // ON = Valid, OFF = Disabled
            $table->boolean('validity')->default(true);

            $table->timestamps();

            $table->index(['customer_id', 'validity']);
            $table->index(['start_date', 'end_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_payments');
    }
};
