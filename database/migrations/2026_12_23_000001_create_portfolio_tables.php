<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profile_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('display_name');
            $table->json('headline');
            $table->json('bio');
            $table->json('summary');
            $table->json('location');
            $table->string('linkedin_url', 2048)->nullable();
            $table->string('github_url', 2048)->nullable();
            $table->string('photo_path')->nullable();
            $table->string('cv_public_path')->nullable();
            $table->boolean('cv_approved')->default(false);
            $table->json('seo_title');
            $table->json('seo_description');
            $table->unsignedTinyInteger('singleton')->default(1)->unique();
            $table->timestamps();
        });
        Schema::create('experiences', function (Blueprint $table): void {
            $table->id();
            $table->string('company');
            $table->json('role');
            $table->json('description');
            $table->json('highlights')->nullable();
            $table->string('start_date', 7)->nullable();
            $table->string('end_date', 7)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('visible')->default(false);
            $table->timestamps();
        });
        Schema::create('educations', function (Blueprint $table): void {
            $table->id();
            $table->string('institution');
            $table->json('degree');
            $table->json('description')->nullable();
            $table->string('start_date', 4)->nullable();
            $table->string('end_date', 4)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('visible')->default(false);
            $table->timestamps();
        });
        Schema::create('certifications', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('issuer');
            $table->date('achieved_date')->nullable();
            $table->string('status');
            $table->string('credential_url', 2048)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('visible')->default(false);
            $table->timestamps();
        });
        Schema::create('skills', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->json('category');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('visible')->default(false);
            $table->timestamps();
        });
        Schema::create('projects', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 150)->unique();
            $table->json('title');
            $table->json('summary');
            $table->json('body');
            $table->json('technologies');
            $table->string('cover_path')->nullable();
            $table->string('external_url', 2048)->nullable();
            $table->string('repository_url', 2048)->nullable();
            $table->boolean('featured')->default(false);
            $table->string('status')->default('draft');
            $table->dateTime('published_at')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->index(['status', 'published_at']);
            $table->timestamps();
        });
        Schema::create('posts', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 150)->unique();
            $table->json('title');
            $table->json('excerpt');
            $table->json('body');
            $table->string('cover_path')->nullable();
            $table->string('status')->default('draft');
            $table->dateTime('published_at')->nullable();
            $table->foreignId('author_id')->constrained('users')->restrictOnDelete();
            $table->json('seo_title')->nullable();
            $table->json('seo_description')->nullable();
            $table->index(['status', 'published_at']);
            $table->timestamps();
        });
        Schema::create('contact_messages', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('subject')->nullable();
            $table->text('message');
            $table->dateTime('privacy_ack_at');
            $table->dateTime('read_at')->nullable();
            $table->string('notification_status')->default('pending');
            $table->dateTime('notified_at')->nullable();
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('skills');
        Schema::dropIfExists('certifications');
        Schema::dropIfExists('educations');
        Schema::dropIfExists('experiences');
        Schema::dropIfExists('profile_settings');
    }
};
