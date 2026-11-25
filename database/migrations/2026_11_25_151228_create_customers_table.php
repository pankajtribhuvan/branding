<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignId('user_id')
            ->unique()
            ->constrained('users')
            ->cascadeOnDelete();
            
            $table->string('business_name');
            $table->string('slug')->unique();

            $table->string('category')->nullable();
            $table->string('taluka')->nullable();
            $table->string('district')->nullable();

            $table->string('owner_name')->nullable();
            $table->string('designation')->nullable();
            $table->string('tagline')->nullable();

            $table->string('theme')->default('theme-1');
            $table->string('photo')->nullable();

            $table->string('mobile2')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('direction')->nullable();

            $table->string('instagram_link')->nullable();
            $table->string('youtube_link')->nullable();
            $table->string('mail')->nullable();
            $table->text('address')->nullable();

            $table->boolean('is_active')->default(true);
            $table->boolean('is_published')->default(false);

            $table->timestamps();

            $table->index('category');
            $table->index('taluka');
            $table->index('district');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
