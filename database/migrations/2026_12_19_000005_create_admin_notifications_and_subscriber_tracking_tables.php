<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_notifications', function (Blueprint $table): void {
            $table->id();
            $table->string('type', 30)->default('system')->index(); // message, hire, comment, subscriber, system
            $table->string('title', 180);
            $table->string('subtitle', 255)->nullable();
            $table->string('url', 255)->nullable();
            $table->string('icon_class', 80)->default('fa-solid fa-bell');
            $table->string('tone', 20)->default('lime'); // lime, sky, violet, amber, rose
            $table->timestamp('read_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::table('subscribers', function (Blueprint $table): void {
            if (! Schema::hasColumn('subscribers', 'last_sent_at')) {
                $table->timestamp('last_sent_at')->nullable()->after('subscribed_at');
            }
            if (! Schema::hasColumn('subscribers', 'emails_sent_count')) {
                $table->unsignedInteger('emails_sent_count')->default(0)->after('subscribed_at');
            }
            if (! Schema::hasColumn('subscribers', 'unsubscribe_token')) {
                $table->string('unsubscribe_token', 64)->nullable()->unique()->after('email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('subscribers', function (Blueprint $table): void {
            $cols = array_filter(
                ['last_sent_at', 'emails_sent_count', 'unsubscribe_token'],
                fn (string $c): bool => Schema::hasColumn('subscribers', $c)
            );
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });

        Schema::dropIfExists('admin_notifications');
    }
};
