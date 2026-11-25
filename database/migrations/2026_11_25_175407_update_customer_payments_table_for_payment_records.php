<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer_payments', function (Blueprint $table) {
            $table->index('customer_id');
        });

        Schema::table('customer_payments', function (Blueprint $table) {
            $table->foreignUuid('customer_plan_request_id')
                ->nullable()
                ->after('plan_id')
                ->constrained('customer_plan_requests')
                ->restrictOnDelete();

            $table->string('payment_method')
                ->nullable()
                ->after('payment_date');

            $table->string('transaction_reference')
                ->nullable()
                ->after('payment_method');
        });

        Schema::table('customer_payments', function (Blueprint $table) {
            // Drop old indexes
            $table->dropIndex('customer_payments_customer_id_validity_index');
            $table->dropIndex('customer_payments_start_date_end_date_index');

            // Drop old composite index columns
            $table->dropColumn([
                'start_date',
                'end_date',
                'validity',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('customer_payments', function (Blueprint $table) {
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('validity')->default(true);
        });

        Schema::table('customer_payments', function (Blueprint $table) {
            $table->index(['customer_id', 'validity']);
            $table->index(['start_date', 'end_date']);

            $table->dropForeign(['customer_plan_request_id']);

            $table->dropColumn([
                'customer_plan_request_id',
                'payment_method',
                'transaction_reference',
            ]);

            $table->dropIndex('customer_payments_customer_id_index');
        });
    }
};
