<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monthly_themes', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->string('slug', 190)->unique();
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('month');
            $table->unsignedSmallInteger('year');
            $table->string('primary_scripture', 180);
            $table->text('supporting_scriptures')->nullable();
            $table->text('declaration')->nullable();
            $table->string('banner_path')->nullable();
            $table->string('status', 30)->default('draft')->index(); // draft, scheduled, published, archived
            $table->timestamp('published_at')->nullable();
            $table->timestamp('activated_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['year', 'month']);
        });

        Schema::create('weekly_highlights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('monthly_theme_id')->constrained('monthly_themes')->cascadeOnDelete();
            $table->string('title', 180);
            $table->unsignedTinyInteger('week_number');
            $table->string('scripture', 180);
            $table->longText('body');
            $table->json('key_lessons')->nullable();
            $table->json('reflection_questions')->nullable();
            $table->json('prayer_points')->nullable();
            $table->json('declarations')->nullable();
            $table->string('featured_image')->nullable();
            $table->string('media_url')->nullable();
            $table->string('study_material_path')->nullable();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 30)->default('draft')->index(); // draft, published, archived
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('sermon_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 130)->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('sermons', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->string('slug', 190)->unique();
            $table->text('description')->nullable();
            $table->string('speaker', 150);
            $table->date('sermon_date')->index();
            $table->string('scripture', 180)->nullable();
            $table->foreignId('category_id')->nullable()->constrained('sermon_categories')->nullOnDelete();
            $table->string('audio_path')->nullable();
            $table->string('video_url')->nullable();
            $table->string('thumbnail_path')->nullable();
            $table->string('duration', 30)->nullable();
            $table->string('visibility', 30)->default('public')->index(); // public, members_only
            $table->string('status', 30)->default('draft')->index(); // draft, published
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sermons');
        Schema::dropIfExists('sermon_categories');
        Schema::dropIfExists('weekly_highlights');
        Schema::dropIfExists('monthly_themes');
    }
};
