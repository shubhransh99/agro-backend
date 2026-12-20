<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_crop_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('brand_products')->cascadeOnDelete();
            $table->foreignId('crop_id')->constrained('crops')->restrictOnDelete();
            $table->text('disease')->nullable();
            $table->string('formulation')->nullable();
            $table->string('dose')->nullable();
            $table->string('dilution')->nullable();
            $table->string('phi')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['product_id', 'sort_order']);
            $table->index(['crop_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_crop_recommendations');
    }
};
