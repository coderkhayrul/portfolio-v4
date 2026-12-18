<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('message_replies', function (Blueprint $table): void {
            $table->id();
            $table->morphs('repliable');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('subject', 200);
            $table->text('body');
            $table->string('attachment_path', 255)->nullable();
            $table->string('delivery_status', 20)->default('queued')->index(); // queued, sent, failed
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('outbound_emails', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('recipient_name', 150)->nullable();
            $table->string('recipient_email', 160)->index();
            $table->string('subject', 200);
            $table->text('body');
            $table->string('attachment_path', 255)->nullable();
            $table->string('delivery_status', 20)->default('sent')->index(); // sent, failed
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        Schema::table('messages', function (Blueprint $table): void {
            if (! Schema::hasColumn('messages', 'replied_at')) {
                $table->timestamp('replied_at')->nullable()->after('is_read');
            }
            if (! Schema::hasColumn('messages', 'status')) {
                $table->string('status', 20)->default('unread')->after('is_read')->index();
            }
        });

        if (Schema::hasTable('hire_inquiries')) {
            Schema::table('hire_inquiries', function (Blueprint $table): void {
                if (! Schema::hasColumn('hire_inquiries', 'replied_at')) {
                    $table->timestamp('replied_at')->nullable()->after('status');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('hire_inquiries')) {
            Schema::table('hire_inquiries', function (Blueprint $table): void {
                if (Schema::hasColumn('hire_inquiries', 'replied_at')) {
                    $table->dropColumn('replied_at');
                }
            });
        }

        Schema::table('messages', function (Blueprint $table): void {
            $cols = array_filter(['replied_at', 'status'], fn (string $c): bool => Schema::hasColumn('messages', $c));
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });

        Schema::dropIfExists('outbound_emails');
        Schema::dropIfExists('message_replies');
    }
};
