<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_visits', function (Blueprint $table): void {
            $table->id();
            $table->string('path', 255)->index();
            $table->string('route_name', 100)->nullable()->index();
            $table->string('visitor_hash', 64)->index();
            $table->string('referrer_host', 180)->nullable();
            $table->string('traffic_source', 40)->default('Direct')->index();
            $table->string('device_type', 20)->default('Desktop')->index();
            $table->date('visited_date')->index();
            $table->timestamps();

            $table->index(['visited_date', 'visitor_hash']);
            $table->index(['visited_date', 'path']);
        });

        Schema::create('site_events', function (Blueprint $table): void {
            $table->id();
            $table->string('event_name', 60)->index();
            $table->string('path', 255)->nullable();
            $table->string('label', 180)->nullable();
            $table->string('visitor_hash', 64)->nullable()->index();
            $table->string('device_type', 20)->default('Desktop');
            $table->json('meta_json')->nullable();
            $table->date('event_date')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_events');
        Schema::dropIfExists('page_visits');
    }
};
