<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\Admin\CategoryController;
use App\Http\Controllers\Api\V1\Admin\CommentController;
use App\Http\Controllers\Api\V1\Admin\DashboardController;
use App\Http\Controllers\Api\V1\Admin\ErrorPageController;
use App\Http\Controllers\Api\V1\Admin\ExperienceController;
use App\Http\Controllers\Api\V1\Admin\HireController as AdminHireApiController;
use App\Http\Controllers\Api\V1\Admin\FaqController;
use App\Http\Controllers\Api\V1\Admin\MailController;
use App\Http\Controllers\Api\V1\Admin\NotificationController;
use App\Http\Controllers\Api\V1\Admin\MediaController;
use App\Http\Controllers\Api\V1\Admin\MessageController;
use App\Http\Controllers\Api\V1\Admin\PageController;
use App\Http\Controllers\Api\V1\Admin\PostController;
use App\Http\Controllers\Api\V1\Admin\ProductController;
use App\Http\Controllers\Api\V1\Admin\ProjectController;
use App\Http\Controllers\Api\V1\Admin\RedirectController;
use App\Http\Controllers\Api\V1\Admin\RepositoryController;
use App\Http\Controllers\Api\V1\Admin\SeoController;
use App\Http\Controllers\Api\V1\Admin\ServiceController;
use App\Http\Controllers\Api\V1\Admin\ServicePlanController;
use App\Http\Controllers\Api\V1\Admin\SettingController;
use App\Http\Controllers\Api\V1\Admin\SkillController;
use App\Http\Controllers\Api\V1\Admin\SubscriberController;
use App\Http\Controllers\Api\V1\Admin\TagController;
use App\Http\Controllers\Api\V1\AuthTokenController;
use App\Http\Controllers\Api\V1\ContactController;
use App\Http\Controllers\Api\V1\HireMeController;
use App\Http\Controllers\Api\V1\NewsletterController;
use App\Http\Controllers\Api\V1\PostCommentController;
use App\Http\Controllers\Api\V1\PublicPortfolioController;
use App\Http\Controllers\Api\V1\TrackingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    /*
    |--------------------------------------------------------------------------
    | Public Portfolio API Routes (/api/v1/*)
    |--------------------------------------------------------------------------
    */
    Route::controller(PublicPortfolioController::class)->group(function (): void {
        Route::get('/health', 'health')->name('health');
        Route::get('/portfolio', 'portfolio')->name('portfolio');
        Route::get('/services', 'services')->name('services.index');
        Route::get('/plans', 'plans')->name('plans.index');
        Route::get('/faqs', 'faqs')->name('faqs.index');
        Route::get('/projects', 'projects')->name('projects.index');
        Route::get('/projects/{slug}', 'projectShow')->name('projects.show');
        Route::get('/posts', 'posts')->name('posts.index');
        Route::get('/posts/{slug}', 'postShow')->name('posts.show');
        Route::get('/products', 'products')->name('products.index');
        Route::get('/repositories', 'repositories')->name('repositories.index');
    });

    Route::post('/contact', [ContactController::class, 'store'])
        ->middleware('throttle:3,1,contact')
        ->name('contact.store');
    Route::get('/hire-me', [HireMeController::class, 'show'])->name('hire-me.show');
    Route::post('/hire-me', [HireMeController::class, 'store'])
        ->middleware('throttle:3,1,hire-me')
        ->name('hire-me.store');
    Route::post('/newsletter', [NewsletterController::class, 'store'])
        ->middleware('throttle:3,1,newsletter')
        ->name('newsletter.store');
    Route::post('/blog/{slug}/comments', [PostCommentController::class, 'store'])
        ->middleware('throttle:3,1,comments')
        ->name('blog.comments.store');
    Route::post('/track-event', [TrackingController::class, 'store'])
        ->middleware('throttle:30,1,track-event')
        ->name('track-event');

    /*
    |--------------------------------------------------------------------------
    | Token Authentication (Mobile / Vue API Clients)
    |--------------------------------------------------------------------------
    */
    Route::post('/auth/token', [AuthTokenController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('auth.token');

    /*
    |--------------------------------------------------------------------------
    | Protected API Routes (Sanctum Stateful Cookie or Bearer Token)
    |--------------------------------------------------------------------------
    */
    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('/user', function (Request $request) {
            return $request->user();
        })->name('user');

        Route::post('/auth/logout', [AuthTokenController::class, 'destroy'])->name('auth.logout');

        Route::prefix('admin')->middleware('throttle:admin')->name('admin.')->group(function (): void {
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
            Route::get('/activity-logs', [DashboardController::class, 'activityLogs'])->name('activity-logs');

            Route::apiResource('services', ServiceController::class);
            Route::apiResource('plans', ServicePlanController::class);
            Route::apiResource('faqs', FaqController::class);
            Route::apiResource('projects', ProjectController::class);
            Route::post('/posts/bulk', [PostController::class, 'bulk'])->name('posts.bulk');
            Route::apiResource('posts', PostController::class);
            Route::apiResource('categories', CategoryController::class);
            Route::apiResource('tags', TagController::class);
            Route::apiResource('experiences', ExperienceController::class);
            Route::apiResource('skills', SkillController::class);
            Route::post('/repositories/sync', [RepositoryController::class, 'sync'])->name('repositories.sync');
            Route::apiResource('repositories', RepositoryController::class);
            Route::apiResource('products', ProductController::class);

            Route::post('/messages/mark-all-read', [MessageController::class, 'markAllRead'])->name('messages.mark-all-read');
            Route::post('/messages/{message}/reply', [MessageController::class, 'reply'])->name('messages.reply');
            Route::apiResource('messages', MessageController::class)->only(['index', 'show', 'update', 'destroy']);

            Route::post('/comments/{comment}/reply', [CommentController::class, 'reply'])->name('comments.reply');
            Route::apiResource('comments', CommentController::class)->only(['index', 'show', 'update', 'destroy']);

            Route::post('/subscribers/import', [SubscriberController::class, 'import'])->name('subscribers.import');
            Route::post('/subscribers/campaign', [SubscriberController::class, 'sendCampaign'])->name('subscribers.campaign');
            Route::post('/subscribers/send-newsletter', [SubscriberController::class, 'sendNewsletter'])->name('subscribers.send-newsletter');
            Route::apiResource('subscribers', SubscriberController::class)->only(['index', 'store', 'show', 'update', 'destroy']);

            Route::apiResource('media', MediaController::class)->only(['index', 'store', 'show', 'update', 'destroy']);
            Route::post('/pages/reorder-header', [PageController::class, 'reorderHeader'])->name('pages.reorder-header');
            Route::patch('/pages/{page}/toggle', [PageController::class, 'toggle'])->name('pages.toggle');
            Route::apiResource('pages', PageController::class)->only(['index', 'store', 'show', 'update', 'destroy']);
            Route::apiResource('redirects', RedirectController::class);

            Route::get('/seo', [SeoController::class, 'index'])->name('seo.index');
            Route::put('/seo', [SeoController::class, 'update'])->name('seo.update');
            Route::get('/error-pages', [ErrorPageController::class, 'index'])->name('error-pages.index');
            Route::put('/error-pages/{code}', [ErrorPageController::class, 'update'])->whereNumber('code')->name('error-pages.update');

            Route::prefix('hire')->name('hire.')->controller(AdminHireApiController::class)->group(function (): void {
                Route::get('/packages', 'packages')->name('packages.index');
                Route::post('/packages', 'storePackage')->name('packages.store');
                Route::put('/packages/{package}', 'updatePackage')->name('packages.update');
                Route::delete('/packages/{package}', 'destroyPackage')->name('packages.destroy');
                Route::get('/inquiries', 'inquiries')->name('inquiries.index');
                Route::put('/inquiries/{inquiry}', 'updateInquiry')->name('inquiries.update');
                Route::delete('/inquiries/{inquiry}', 'destroyInquiry')->name('inquiries.destroy');
                Route::get('/inquiries/{inquiry}/attachment', 'downloadAttachment')->name('inquiries.attachment');
                Route::put('/settings', 'updateSettings')->name('settings.update');
            });
            Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
            Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
            Route::post('/settings/mail', [MailController::class, 'saveSettings'])->name('settings.mail.save');
            Route::post('/settings/mail/test', [MailController::class, 'sendTest'])->name('settings.mail.test');
            Route::post('/emails/send', [MailController::class, 'sendDirect'])->name('emails.send');
            Route::get('/emails/outbound', [MailController::class, 'outboundIndex'])->name('emails.outbound');
            Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
            Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
            Route::post('/settings/clear-cache', [SettingController::class, 'clearCache'])->name('settings.clear-cache');
        });
    });
});
