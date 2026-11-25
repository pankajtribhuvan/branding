
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_plan_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('customer_id')
                ->constrained('customers')
                ->restrictOnDelete();

            $table->foreignUuid('plan_id')
                ->constrained('plans')
                ->restrictOnDelete();

            // Plan price at the time of selection
            $table->decimal('plan_price', 10, 2);

            // pending, approved, rejected, cancelled
            $table->string('status')->default('pending');

            $table->text('admin_remarks')->nullable();

            $table->timestamps();

            $table->index(['customer_id', 'status']);
            $table->index(['plan_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_plan_requests');
    }
};
