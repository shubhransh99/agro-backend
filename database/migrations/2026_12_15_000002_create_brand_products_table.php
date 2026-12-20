<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brand_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('catalog_categories')->restrictOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('thumbnail_image')->nullable();
            $table->string('msds_path')->nullable();
            $table->text('short_description')->nullable();
            $table->string('formulation')->nullable();
            $table->json('pack_sizes')->nullable();
            $table->string('registration_no')->nullable();
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();

            $table->index(['status', 'sort_order', 'name'], 'brand_products_status_sort_name_index');
            $table->index(['category_id', 'status'], 'brand_products_category_status_index');
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('brand_products');
    }
};
