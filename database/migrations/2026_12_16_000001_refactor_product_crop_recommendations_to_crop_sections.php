<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('product_crop_recommendation_images');
        Schema::dropIfExists('product_crop_recommendations');
        Schema::dropIfExists('crops');

        Schema::create('product_crop_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('brand_products')->cascadeOnDelete();
            $table->string('crop_name');
            $table->string('crop_slug');
            $table->text('disease')->nullable();
            $table->string('formulation')->nullable();
            $table->string('dilution')->nullable();
            $table->string('phi')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['product_id', 'sort_order']);
            $table->index(['crop_slug', 'product_id']);
        });
    }

    public function down(): void
    {
        // This structural rollback cannot recover data dropped by up().
        Schema::dropIfExists('product_crop_recommendations');

        Schema::create('crops', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'sort_order', 'name'], 'crops_active_sort_name_index');
            $table->index('name');
        });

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
};
