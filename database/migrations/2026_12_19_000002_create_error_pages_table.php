<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('error_pages', function (Blueprint $table): void {
            $table->id();
            $table->unsignedSmallInteger('code')->unique();
            $table->string('badge_text', 120);
            $table->string('title', 180);
            $table->text('description');
            $table->string('primary_btn_text', 80)->default('Back to Home');
            $table->string('primary_btn_url', 255)->default('/');
            $table->string('secondary_btn_text', 80)->nullable();
            $table->string('secondary_btn_url', 255)->nullable();
            $table->boolean('show_search')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('error_pages');
    }
};
