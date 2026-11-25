
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('plan');
            $table->decimal('price', 10, 2);

            $table->unsignedInteger('photo_limit')->default(8);
            $table->unsignedInteger('video_limit')->default(8);

            $table->boolean('is_ads')->default(false);
            $table->boolean('is_inquiry_form')->default(false);
            $table->boolean('is_google_review')->default(false);
            $table->boolean('is_wp_autoreply')->default(false);

            // Active = available for new purchases
            // Inactive = locked plan
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
