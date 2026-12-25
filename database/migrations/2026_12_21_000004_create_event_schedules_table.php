<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['event_id', 'starts_at', 'id'], 'event_schedules_event_starts_id_index');
            $table->index(['starts_at', 'event_id'], 'event_schedules_starts_event_index');
        });

        DB::statement('ALTER TABLE `event_schedules` ADD CONSTRAINT `event_schedules_ends_after_starts_check` CHECK (`ends_at` IS NULL OR `ends_at` >= `starts_at`)');
    }

    public function down(): void
    {
        Schema::dropIfExists('event_schedules');
    }
};
