<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news_media_categories', function (Blueprint $table) {
            $table->id();
            $table->enum('group', ['news', 'event']);
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['group', 'slug']);
            $table->index(['group', 'is_active', 'sort_order', 'id'], 'news_media_categories_group_active_sort_id_index');
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news_media_categories');
    }
};
