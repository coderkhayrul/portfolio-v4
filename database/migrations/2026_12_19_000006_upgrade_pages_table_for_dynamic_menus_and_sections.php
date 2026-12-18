<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            if (! Schema::hasColumn('pages', 'route_url')) {
                $table->string('route_url', 255)->nullable()->after('slug');
            }
            if (! Schema::hasColumn('pages', 'menu_label')) {
                $table->string('menu_label', 80)->nullable()->after('title');
            }
            if (! Schema::hasColumn('pages', 'description')) {
                $table->string('description', 255)->nullable()->after('menu_label');
            }
            if (! Schema::hasColumn('pages', 'show_in_header')) {
                $table->boolean('show_in_header')->default(true)->after('is_published')->index();
            }
            if (! Schema::hasColumn('pages', 'show_in_footer')) {
                $table->boolean('show_in_footer')->default(true)->after('show_in_header');
            }
            if (! Schema::hasColumn('pages', 'header_order')) {
                $table->integer('header_order')->default(0)->after('show_in_footer')->index();
            }
            if (! Schema::hasColumn('pages', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('header_order')->index();
            }
            if (! Schema::hasColumn('pages', 'is_system_page')) {
                $table->boolean('is_system_page')->default(true)->after('is_active');
            }
            if (! Schema::hasColumn('pages', 'hero_badge')) {
                $table->string('hero_badge', 150)->nullable()->after('icon');
            }
            if (! Schema::hasColumn('pages', 'hero_title')) {
                $table->string('hero_title', 255)->nullable()->after('hero_badge');
            }
            if (! Schema::hasColumn('pages', 'hero_subtitle')) {
                $table->text('hero_subtitle')->nullable()->after('hero_title');
            }
            if (! Schema::hasColumn('pages', 'sections_config')) {
                $table->json('sections_config')->nullable()->after('content_json');
            }
            if (! Schema::hasColumn('pages', 'content_blocks')) {
                $table->json('content_blocks')->nullable()->after('sections_config');
            }
            if (! Schema::hasColumn('pages', 'og_image')) {
                $table->string('og_image', 255)->nullable()->after('meta_description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            $cols = array_filter([
                'route_url', 'menu_label', 'description',
                'show_in_header', 'show_in_footer', 'header_order',
                'is_active', 'is_system_page',
                'hero_badge', 'hero_title', 'hero_subtitle',
                'sections_config', 'content_blocks', 'og_image',
            ], fn (string $c): bool => Schema::hasColumn('pages', $c));

            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
