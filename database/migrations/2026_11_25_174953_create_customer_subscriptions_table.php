<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_subscriptions', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('customer_id')
                ->constrained('customers')
                ->restrictOnDelete();

            $table->foreignUuid('plan_id')
                ->constrained('plans')
                ->restrictOnDelete();

            $table->foreignUuid('customer_plan_request_id')
                ->unique()
                ->constrained('customer_plan_requests')
                ->restrictOnDelete();

            $table->date('start_date');
            $table->date('end_date');

            // active, expired, cancelled
            $table->string('status')->default('active');

            $table->timestamps();

            $table->index(['customer_id', 'status']);
            $table->index(['start_date', 'end_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_subscriptions');
    }
};
