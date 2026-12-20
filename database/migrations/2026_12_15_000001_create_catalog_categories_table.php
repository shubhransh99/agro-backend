<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catalog_categories', function (Blueprint $table) {
            $table->id();
            $table->enum('catalog_group', ['brand_products', 'technical_grade', 'bulk_products', 'exports']);
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['catalog_group', 'slug']);
            $table->index(['catalog_group', 'is_active', 'sort_order'], 'catalog_categories_group_active_sort_index');
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalog_categories');
    }
};
