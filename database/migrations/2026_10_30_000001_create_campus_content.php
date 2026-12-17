<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name');
            $table->string('short_name');
            $table->text('description');
            $table->string('logo_path')->nullable();
            $table->text('address');
            $table->string('email');
            $table->string('phone');
            $table->string('whatsapp');
            $table->string('map_url', 1000);
            $table->string('pmb_url', 1000);
            foreach (['instagram_url', 'youtube_url', 'facebook_url'] as $field) {
                $table->string($field, 1000)->nullable();
            }
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        foreach (['pages', 'programs', 'facilities', 'posts', 'events', 'banners', 'home_sections'] as $name) {
            Schema::create($name, function (Blueprint $table) use ($name) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->text('excerpt')->nullable();
                $table->longText('body')->nullable();
                $table->string('image_path')->nullable();
                $table->string('image_alt')->nullable();
                $table->string('status')->default('draft')->index();
                $table->boolean('is_visible')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamp('published_at')->nullable();
                $table->string('meta_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->string('source_url', 1000)->nullable();
                if ($name === 'programs') {
                    $table->string('degree')->nullable();
                    $table->text('career_prospects')->nullable();
                }
                if ($name === 'posts') {
                    $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
                }
                if ($name === 'events') {
                    $table->dateTime('starts_at')->nullable();
                    $table->dateTime('ends_at')->nullable();
                    $table->string('location')->nullable();
                }
                if ($name === 'banners' || $name === 'home_sections') {
                    $table->string('link_label')->nullable();
                    $table->string('link_url', 1000)->nullable();
                }
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        foreach (['home_sections', 'banners', 'events', 'posts', 'facilities', 'programs', 'pages', 'categories', 'site_settings'] as $name) {
            Schema::dropIfExists($name);
        }
    }
};
