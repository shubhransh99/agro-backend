<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->nullable()->constrained('brand_products')->nullOnDelete();
            $table->string('product_name_snapshot');
            $table->string('full_name');
            $table->string('email');
            $table->text('message');
            $table->boolean('terms_accepted');
            $table->enum('status', ['new', 'contacted', 'qualified', 'won', 'lost', 'spam'])->default('new');
            $table->text('internal_notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->index('email');
            $table->index(['status', 'created_at'], 'product_leads_status_created_at_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_leads');
    }
};
