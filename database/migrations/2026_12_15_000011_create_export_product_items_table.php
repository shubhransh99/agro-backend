<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('export_product_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('catalog_categories')->restrictOnDelete();
            $table->string('name');
            $table->text('active_ingredient')->nullable();
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['status', 'sort_order', 'name'], 'export_items_status_sort_name_index');
            $table->index(['category_id', 'status'], 'export_items_category_status_index');
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('export_product_items');
    }
};
