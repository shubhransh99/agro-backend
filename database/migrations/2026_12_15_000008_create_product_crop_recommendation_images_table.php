<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('product_crop_recommendation_images')) {
            return;
        }

        Schema::create('product_crop_recommendation_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_crop_recommendation_id')
                ->constrained('product_crop_recommendations')
                ->cascadeOnDelete();
            $table->string('image_path');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(
                ['product_crop_recommendation_id', 'sort_order'],
                'crop_recommendation_images_parent_sort_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_crop_recommendation_images');
    }
};
