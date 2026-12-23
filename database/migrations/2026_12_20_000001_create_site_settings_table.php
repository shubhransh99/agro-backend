<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->string('site_name')->nullable();
            $table->string('header_logo')->nullable();
            $table->string('footer_logo')->nullable();
            $table->string('favicon')->nullable();
            $table->string('default_og_image')->nullable();
            $table->string('logo_link', 2048)->default('/');
            $table->text('footer_description')->nullable();
            $table->text('copyright_text')->nullable();
            $table->text('address')->nullable();
            $table->text('default_meta_description')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->string('facebook_url', 2048)->nullable();
            $table->string('instagram_url', 2048)->nullable();
            $table->string('linkedin_url', 2048)->nullable();
            $table->string('youtube_url', 2048)->nullable();
            $table->string('default_meta_title')->nullable();
            $table->timestamps();
        });

        DB::statement(
            'ALTER TABLE site_settings ADD CONSTRAINT site_settings_singleton_check CHECK (id = 1)'
        );

        $timestamp = now();

        DB::table('site_settings')->insert([
            'id' => 1,
            'site_name' => 'Agro Pharma',
            'logo_link' => '/',
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
