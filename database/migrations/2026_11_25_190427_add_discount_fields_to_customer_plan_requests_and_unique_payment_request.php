<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer_plan_requests', function (Blueprint $table) {
            $table->decimal('discount_amount', 10, 2)
                ->default(0)
                ->after('plan_price');

            $table->text('discount_reason')
                ->nullable()
                ->after('discount_amount');
        });

        Schema::table('customer_payments', function (Blueprint $table) {
            $table->unique('customer_plan_request_id');
        });
    }

    public function down(): void
    {
        Schema::table('customer_payments', function (Blueprint $table) {
            $table->dropUnique(
                'customer_payments_customer_plan_request_id_unique'
            );
        });

        Schema::table('customer_plan_requests', function (Blueprint $table) {
            $table->dropColumn([
                'discount_amount',
                'discount_reason',
            ]);
        });
    }
};
