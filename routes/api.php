<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\Admin\CategoryController;
use App\Http\Controllers\Api\V1\Admin\CommentController;
use App\Http\Controllers\Api\V1\Admin\DashboardController;
use App\Http\Controllers\Api\V1\Admin\ExperienceController;
use App\Http\Controllers\Api\V1\Admin\MediaController;
use App\Http\Controllers\Api\V1\Admin\MessageController;
use App\Http\Controllers\Api\V1\Admin\PageController;
use App\Http\Controllers\Api\V1\Admin\PostController;
use App\Http\Controllers\Api\V1\Admin\ProductController;
use App\Http\Controllers\Api\V1\Admin\ProjectController;
use App\Http\Controllers\Api\V1\Admin\RepositoryController;
use App\Http\Controllers\Api\V1\Admin\SeoController;
use App\Http\Controllers\Api\V1\Admin\ServiceController;
use App\Http\Controllers\Api\V1\Admin\SettingController;
use App\Http\Controllers\Api\V1\Admin\SkillController;
use App\Http\Controllers\Api\V1\Admin\SubscriberController;
use App\Http\Controllers\Api\V1\Admin\TagController;
use App\Http\Controllers\Api\V1\AuthTokenController;
use App\Http\Controllers\Api\V1\ContactController;
use App\Http\Controllers\Api\V1\NewsletterController;
use App\Http\Controllers\Api\V1\PostCommentController;
use App\Http\Controllers\Api\V1\PublicPortfolioController;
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
    Route::post('/newsletter', [NewsletterController::class, 'store'])
        ->middleware('throttle:3,1,newsletter')
        ->name('newsletter.store');
    Route::post('/blog/{slug}/comments', [PostCommentController::class, 'store'])
        ->middleware('throttle:3,1,comments')
        ->name('blog.comments.store');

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
            Route::apiResource('projects', ProjectController::class);
            Route::apiResource('posts', PostController::class);
            Route::apiResource('categories', CategoryController::class);
            Route::apiResource('tags', TagController::class);
            Route::apiResource('experiences', ExperienceController::class);
            Route::apiResource('skills', SkillController::class);
            Route::apiResource('repositories', RepositoryController::class);
            Route::apiResource('products', ProductController::class);
            Route::apiResource('messages', MessageController::class)->only(['index', 'show', 'update', 'destroy']);
            Route::apiResource('comments', CommentController::class)->only(['index', 'show', 'update', 'destroy']);
            Route::apiResource('subscribers', SubscriberController::class)->only(['index', 'show', 'destroy']);
            Route::apiResource('media', MediaController::class)->only(['index', 'store', 'show', 'destroy']);
            Route::apiResource('pages', PageController::class)->only(['index', 'show', 'update']);

            Route::get('/seo', [SeoController::class, 'index'])->name('seo.index');
            Route::put('/seo', [SeoController::class, 'update'])->name('seo.update');
            Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
            Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
        });
    });
});
