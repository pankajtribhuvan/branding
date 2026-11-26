<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer_plan_requests', function (Blueprint $table) {

            // new, renewal, upgrade
            // Nullable so existing historical requests remain unchanged.
            $table->string('request_type')
                ->nullable()
                ->after('discount_reason');

            // Existing subscription being upgraded
            $table->foreignUuid('upgrade_from_subscription_id')
                ->nullable()
                ->after('request_type')
                ->constrained('customer_subscriptions')
                ->restrictOnDelete();

            // Credit for the existing plan price
            $table->decimal('upgrade_credit', 10, 2)
                ->default(0)
                ->after('upgrade_from_subscription_id');
        });
    }

    public function down(): void
    {
        Schema::table('customer_plan_requests', function (Blueprint $table) {

            $table->dropForeign([
                'upgrade_from_subscription_id'
            ]);

            $table->dropColumn([
                'request_type',
                'upgrade_from_subscription_id',
                'upgrade_credit',
            ]);
        });
    }
};
