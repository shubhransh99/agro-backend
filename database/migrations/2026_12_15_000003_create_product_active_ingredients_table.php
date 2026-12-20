<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_active_ingredients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('brand_products')->cascadeOnDelete();
            $table->string('name');
            $table->string('concentration')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['product_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_active_ingredients');
    }
};
