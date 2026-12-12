<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->text('summary');
            $table->longText('challenge')->nullable();
            $table->longText('approach')->nullable();
            $table->longText('outcome')->nullable();
            $table->json('architecture_json')->nullable();
            $table->json('tech_stack_json')->nullable();
            $table->json('highlights_json')->nullable();
            $table->json('metrics_json')->nullable();
            $table->string('client')->nullable();
            $table->string('role')->nullable();
            $table->string('timeline')->nullable();
            $table->string('year', 10)->nullable();
            $table->string('live_url')->nullable();
            $table->string('github_url')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('thumb_tint', 30)->default('t-lime');
            $table->json('gallery_json')->nullable();
            $table->boolean('is_flagship')->default(false)->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->string('status')->default('published')->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('github_repos', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('language')->nullable();
            $table->string('language_color', 20)->nullable();
            $table->unsignedInteger('stars')->default(0);
            $table->unsignedInteger('forks')->default(0);
            $table->string('repo_url')->nullable();
            $table->boolean('is_featured')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('digital_products', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('short_desc');
            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('old_price', 10, 2)->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('thumb_tint', 30)->default('t-lime');
            $table->string('badge_text')->nullable();
            $table->string('demo_url')->nullable();
            $table->json('tags_json')->nullable();
            $table->string('status')->default('coming_soon')->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('digital_products');
        Schema::dropIfExists('github_repos');
        Schema::dropIfExists('projects');
    }
};
