<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hire_packages', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 150);
            $table->string('subtitle', 255)->nullable();
            $table->string('badge_text', 60)->nullable();
            $table->string('price_label', 80);
            $table->string('billing_cycle', 30)->default('fixed'); // fixed, monthly, hourly
            $table->json('features_json')->nullable();
            $table->string('icon_class', 80)->default('fa-solid fa-rocket');
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('hire_inquiries', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 120);
            $table->string('email', 160);
            $table->string('phone', 60)->nullable();
            $table->string('company_name', 150)->nullable();
            $table->string('engagement_type', 100);
            $table->string('service_needed', 120);
            $table->string('budget_range', 80)->nullable();
            $table->string('timeline', 80)->nullable();
            $table->text('project_brief');
            $table->string('attachment_path', 255)->nullable();
            $table->string('status', 30)->default('new')->index(); // new, reviewing, call_scheduled, proposal_sent, won, archived
            $table->text('admin_notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hire_inquiries');
        Schema::dropIfExists('hire_packages');
    }
};
