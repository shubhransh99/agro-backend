<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_opening_id')->nullable()->constrained('job_openings')->nullOnDelete();
            $table->string('reference', 32)->unique();
            $table->string('job_title_snapshot');
            $table->string('department_name_snapshot');
            $table->string('full_name');
            $table->string('email');
            $table->string('phone', 50);
            $table->string('resume_path', 2048);
            $table->string('resume_original_name');
            $table->string('resume_mime_type');
            $table->unsignedBigInteger('resume_size');
            $table->text('cover_letter')->nullable();
            $table->boolean('terms_accepted');
            $table->enum('status', ['applied', 'shortlisted', 'interviewed', 'rejected', 'hired', 'spam'])
                ->default('applied');
            $table->text('internal_notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->index('email');
            $table->index(['status', 'created_at'], 'job_applications_status_created_index');
            $table->index(
                ['job_opening_id', 'status', 'created_at'],
                'job_applications_job_status_created_index',
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
