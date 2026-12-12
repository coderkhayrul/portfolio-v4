<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('short_desc');
            $table->longText('full_desc')->nullable();
            $table->string('icon')->default('fa-solid fa-code');
            $table->json('features')->nullable();
            $table->json('deliverables_json')->nullable();
            $table->json('tech_json')->nullable();
            $table->string('price_label')->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('experiences', function (Blueprint $table): void {
            $table->id();
            $table->string('role');
            $table->string('company');
            $table->string('period');
            $table->string('location')->nullable();
            $table->text('description')->nullable();
            $table->json('highlights_json')->nullable();
            $table->json('tags_json')->nullable();
            $table->boolean('is_current')->default(false)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('skills', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('group')->default('backend')->index();
            $table->string('icon_class')->nullable();
            $table->string('icon_color')->nullable();
            $table->unsignedTinyInteger('proficiency')->default(80);
            $table->boolean('is_primary')->default(false)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skills');
        Schema::dropIfExists('experiences');
        Schema::dropIfExists('services');
    }
};
