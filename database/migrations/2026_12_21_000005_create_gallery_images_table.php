<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->nullable()->constrained('events')->nullOnDelete();
            $table->string('image');
            $table->string('alt_text');
            $table->text('caption')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('show_in_global_gallery')->default(false);
            $table->unsignedInteger('event_sort_order')->default(0);
            $table->unsignedInteger('global_sort_order')->default(0);
            $table->timestamps();

            $table->index(['event_id', 'is_active', 'event_sort_order', 'id'], 'gallery_images_event_active_sort_id_index');
            $table->index(['is_active', 'show_in_global_gallery', 'global_sort_order', 'id'], 'gallery_images_active_global_sort_id_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_images');
    }
};
