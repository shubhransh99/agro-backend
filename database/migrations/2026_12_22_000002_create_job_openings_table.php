<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_openings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained('departments')->restrictOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('short_description')->nullable();
            $table->string('location')->nullable();
            $table->string('location_city')->nullable();
            $table->string('location_region')->nullable();
            $table->char('location_country', 2)->nullable();
            $table->enum('work_mode', ['on_site', 'hybrid', 'remote'])->nullable();
            $table->enum('employment_type', ['full_time', 'part_time', 'contract', 'internship'])->nullable();
            $table->longText('overview')->nullable();
            $table->longText('primary_duties')->nullable();
            $table->longText('qualifications')->nullable();
            $table->enum('status', ['draft', 'published', 'closed'])->default('draft');
            $table->unsignedInteger('sort_order')->default(0);
            $table->dateTime('published_at')->nullable();
            $table->dateTime('application_deadline')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();

            $table->index(
                ['status', 'application_deadline', 'sort_order', 'published_at', 'id'],
                'job_openings_public_list_index',
            );
            $table->index(['department_id', 'status'], 'job_openings_department_status_index');
            $table->index(['work_mode', 'status'], 'job_openings_work_status_index');
            $table->index(['employment_type', 'status'], 'job_openings_employment_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_openings');
    }
};
