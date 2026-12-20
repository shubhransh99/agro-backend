<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('technical_grade_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('catalog_categories')->restrictOnDelete();
            $table->string('name');
            $table->string('class_name')->nullable();
            $table->string('cas_number')->nullable();
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['status', 'sort_order', 'name'], 'technical_items_status_sort_name_index');
            $table->index(['category_id', 'status'], 'technical_items_category_status_index');
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('technical_grade_items');
    }
};
