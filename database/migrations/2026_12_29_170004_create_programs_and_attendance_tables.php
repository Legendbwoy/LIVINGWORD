<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->string('slug', 190)->unique();
            $table->text('description')->nullable();
            $table->string('category', 80)->index(); // conference, retreat, worship, outreach, bible_study
            $table->string('event_type', 30)->default('physical'); // physical, online, hybrid
            $table->string('venue', 180)->nullable();
            $table->string('banner_path')->nullable();
            $table->timestamp('starts_at')->index();
            $table->timestamp('ends_at')->nullable();
            $table->boolean('registration_required')->default(false);
            $table->unsignedInteger('registration_capacity')->nullable();
            $table->timestamp('registration_deadline')->nullable();
            $table->foreignId('responsible_department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('contact_person', 150)->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->string('status', 30)->default('draft')->index(); // draft, published, registration_open, completed, archived, cancelled
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('program_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->string('registration_status', 30)->default('registered'); // registered, waitlisted, cancelled
            $table->timestamp('registered_at');
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamps();

            $table->unique(['program_id', 'member_id']);
        });

        Schema::create('program_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
            $table->string('file_path');
            $table->string('media_type', 20)->default('image'); // image, video
            $table->string('caption')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('visibility', 30)->default('public')->index(); // public, members_only
            $table->timestamps();
        });

        Schema::create('attendance_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('session_name', 180);
            $table->timestamp('starts_at');
            $table->timestamp('ends_at')->nullable();
            $table->string('checkin_token_hash')->nullable();
            $table->string('status', 30)->default('open')->index(); // open, closed
            $table->timestamps();
        });

        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attendance_session_id')->constrained('attendance_sessions')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->timestamp('checkin_at');
            $table->timestamp('checkout_at')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('recording_method', 30)->default('manual'); // manual, lookup, qr, online, bulk
            $table->string('verification_status', 30)->default('verified');
            $table->timestamps();

            $table->unique(['attendance_session_id', 'member_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
        Schema::dropIfExists('attendance_sessions');
        Schema::dropIfExists('program_media');
        Schema::dropIfExists('program_registrations');
        Schema::dropIfExists('programs');
    }
};
