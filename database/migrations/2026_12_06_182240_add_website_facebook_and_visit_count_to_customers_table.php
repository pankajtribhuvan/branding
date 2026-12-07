<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('website_url')->nullable();
            $table->string('facebook_url')->nullable();
            $table->unsignedBigInteger('slug_visit_count')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn([
                'website_url',
                'facebook_url',
                'slug_visit_count',
            ]);
        });
    }
};
