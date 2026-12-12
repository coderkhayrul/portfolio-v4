<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('avatar')->nullable()->after('email');
            $table->string('job_title')->nullable()->after('avatar');
        });

        Schema::table('pages', function (Blueprint $table): void {
            $table->string('template', 40)->default('landing')->after('title');
            $table->string('icon', 80)->nullable()->after('template');
            $table->string('focus_keyword')->nullable()->after('meta_description');
            $table->string('canonical_url')->nullable()->after('focus_keyword');
            $table->boolean('allow_indexing')->default(true)->after('canonical_url');
            $table->boolean('is_front_page')->default(false)->after('is_published');
            $table->unsignedInteger('sort_order')->default(0)->index()->after('is_front_page');
        });

        Schema::table('categories', function (Blueprint $table): void {
            $table->string('color', 20)->default('#c6f432')->after('type');
            $table->unsignedInteger('sort_order')->default(0)->index()->after('description');
        });

        Schema::table('services', function (Blueprint $table): void {
            $table->string('cover_image')->nullable()->after('icon');
            $table->decimal('price', 10, 2)->nullable()->after('tech_json');
            $table->string('price_unit', 40)->default('one-time')->after('price');
            $table->boolean('hide_price')->default(false)->after('price_label');
            $table->boolean('show_home')->default(true)->index()->after('is_active');
            $table->string('meta_title')->nullable()->after('show_home');
            $table->text('meta_description')->nullable()->after('meta_title');
        });

        Schema::table('experiences', function (Blueprint $table): void {
            $table->string('employment_type', 40)->default('Full-time')->after('company');
            $table->string('start_date', 20)->nullable()->after('period');
            $table->string('end_date', 20)->nullable()->after('start_date');
        });

        Schema::table('projects', function (Blueprint $table): void {
            $table->string('team_size', 60)->nullable()->after('timeline');
            $table->longText('overview')->nullable()->after('summary');
            $table->json('constraints_json')->nullable()->after('challenge');
            $table->json('approach_json')->nullable()->after('approach');
            $table->longText('learnings')->nullable()->after('metrics_json');
            $table->boolean('show_home')->default(true)->index()->after('is_featured');
            $table->string('meta_title')->nullable()->after('sort_order');
            $table->text('meta_description')->nullable()->after('meta_title');
            $table->string('focus_keyword')->nullable()->after('meta_description');
            $table->string('canonical_url')->nullable()->after('focus_keyword');
            $table->boolean('allow_indexing')->default(true)->after('canonical_url');
        });

        Schema::table('posts', function (Blueprint $table): void {
            $table->boolean('comments_enabled')->default(true)->after('is_featured');
            $table->string('meta_title')->nullable()->after('published_at');
            $table->text('meta_description')->nullable()->after('meta_title');
            $table->string('focus_keyword')->nullable()->after('meta_description');
            $table->string('canonical_url')->nullable()->after('focus_keyword');
            $table->boolean('allow_indexing')->default(true)->after('canonical_url');
        });

        Schema::table('comments', function (Blueprint $table): void {
            $table->foreignId('parent_id')->nullable()->after('post_id')->constrained('comments')->cascadeOnDelete();
            $table->string('website')->nullable()->after('email');
            $table->string('status', 30)->default('pending')->index()->after('is_approved');
            $table->string('ip_address', 45)->nullable()->after('status');
            $table->boolean('is_admin_reply')->default(false)->after('ip_address');
        });

        Schema::table('github_repos', function (Blueprint $table): void {
            $table->boolean('is_visible')->default(true)->index()->after('is_featured');
            $table->timestamp('repo_updated_at')->nullable()->after('sort_order');
        });

        Schema::table('digital_products', function (Blueprint $table): void {
            $table->string('type', 50)->default('Script')->after('slug');
            $table->string('version', 30)->default('1.0.0')->after('badge_text');
            $table->unsignedInteger('sales_count')->default(0)->after('version');
            $table->string('file_path')->nullable()->after('demo_url');
        });

        Schema::table('messages', function (Blueprint $table): void {
            $table->string('source', 40)->default('contact')->index()->after('id');
            $table->string('subject')->nullable()->after('service');
            $table->string('label', 60)->nullable()->index()->after('subject');
            $table->string('folder', 30)->default('inbox')->index()->after('is_read');
            $table->boolean('is_starred')->default(false)->index()->after('folder');
            $table->string('lead_status', 30)->default('New')->index()->after('is_starred');
            $table->string('attachment_path')->nullable()->after('message');
            $table->json('replies_json')->nullable()->after('attachment_path');
            $table->json('meta_json')->nullable()->after('replies_json');
            $table->string('user_agent')->nullable()->after('ip_address');
            $table->string('source_page', 120)->nullable()->after('user_agent');
        });

        Schema::table('subscribers', function (Blueprint $table): void {
            $table->string('name')->nullable()->after('email');
            $table->string('source', 60)->default('Footer')->after('name');
            $table->string('status', 30)->default('active')->index()->after('is_active');
            $table->unsignedTinyInteger('open_rate')->default(0)->after('status');
            $table->timestamp('subscribed_at')->nullable()->after('open_rate');
        });

        Schema::table('media', function (Blueprint $table): void {
            $table->string('folder', 60)->default('Uploads')->index()->after('file_path');
            $table->string('disk', 30)->default('public')->after('folder');
        });

        Schema::table('activity_logs', function (Blueprint $table): void {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('user_id');
        });

        Schema::table('media', function (Blueprint $table): void {
            $table->dropColumn(['folder', 'disk']);
        });

        Schema::table('subscribers', function (Blueprint $table): void {
            $table->dropColumn(['name', 'source', 'status', 'open_rate', 'subscribed_at']);
        });

        Schema::table('messages', function (Blueprint $table): void {
            $table->dropColumn([
                'source', 'subject', 'label', 'folder', 'is_starred',
                'lead_status', 'attachment_path', 'replies_json', 'meta_json',
                'user_agent', 'source_page',
            ]);
        });

        Schema::table('digital_products', function (Blueprint $table): void {
            $table->dropColumn(['type', 'version', 'sales_count', 'file_path']);
        });

        Schema::table('github_repos', function (Blueprint $table): void {
            $table->dropColumn(['is_visible', 'repo_updated_at']);
        });

        Schema::table('comments', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('parent_id');
            $table->dropColumn(['website', 'status', 'ip_address', 'is_admin_reply']);
        });

        Schema::table('posts', function (Blueprint $table): void {
            $table->dropColumn([
                'comments_enabled', 'meta_title', 'meta_description',
                'focus_keyword', 'canonical_url', 'allow_indexing',
            ]);
        });

        Schema::table('projects', function (Blueprint $table): void {
            $table->dropColumn([
                'team_size', 'overview', 'constraints_json', 'approach_json',
                'learnings', 'show_home', 'meta_title', 'meta_description',
                'focus_keyword', 'canonical_url', 'allow_indexing',
            ]);
        });

        Schema::table('experiences', function (Blueprint $table): void {
            $table->dropColumn(['employment_type', 'start_date', 'end_date']);
        });

        Schema::table('services', function (Blueprint $table): void {
            $table->dropColumn([
                'cover_image', 'price', 'price_unit', 'hide_price',
                'show_home', 'meta_title', 'meta_description',
            ]);
        });

        Schema::table('categories', function (Blueprint $table): void {
            $table->dropColumn(['color', 'sort_order']);
        });

        Schema::table('pages', function (Blueprint $table): void {
            $table->dropColumn([
                'template', 'icon', 'focus_keyword', 'canonical_url',
                'allow_indexing', 'is_front_page', 'sort_order',
            ]);
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['avatar', 'job_title']);
        });
    }
};
