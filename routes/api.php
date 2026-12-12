<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\Admin\AdminEndpointController;
use App\Http\Controllers\Api\V1\AuthTokenController;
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
        Route::get('/portfolio', 'endpoint')->defaults('resource', 'portfolio')->name('portfolio');
        Route::get('/services', 'endpoint')->defaults('resource', 'services')->name('services.index');
        Route::get('/projects', 'endpoint')->defaults('resource', 'projects')->name('projects.index');
        Route::get('/projects/{slug}', 'endpoint')->defaults('resource', 'project')->name('projects.show');
        Route::get('/posts', 'endpoint')->defaults('resource', 'posts')->name('posts.index');
        Route::get('/posts/{slug}', 'endpoint')->defaults('resource', 'post')->name('posts.show');
        Route::get('/products', 'endpoint')->defaults('resource', 'products')->name('products.index');
        Route::get('/repositories', 'endpoint')->defaults('resource', 'repositories')->name('repositories.index');

        Route::middleware('throttle:3,1')->group(function (): void {
            Route::post('/contact', 'endpoint')->defaults('resource', 'contact')->name('contact.store');
            Route::post('/newsletter', 'endpoint')->defaults('resource', 'newsletter')->name('newsletter.store');
            Route::post('/blog/{slug}/comments', 'endpoint')->defaults('resource', 'comment')->name('blog.comments.store');
        });
    });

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

        Route::prefix('admin')
            ->name('admin.')
            ->controller(AdminEndpointController::class)
            ->group(function (): void {
                Route::get('/dashboard', 'handle')->defaults('resource', 'dashboard')->name('dashboard');
                Route::get('/activity-logs', 'handle')->defaults('resource', 'activity-logs')->name('activity-logs');

                foreach ([
                    'services',
                    'projects',
                    'posts',
                    'categories',
                    'tags',
                    'experiences',
                    'skills',
                    'repositories',
                    'products',
                    'messages',
                    'comments',
                    'subscribers',
                    'media',
                    'pages',
                ] as $resource) {
                    Route::get("/{$resource}", 'handle')->defaults('resource', $resource)->name("{$resource}.index");
                    Route::post("/{$resource}", 'handle')->defaults('resource', $resource)->name("{$resource}.store");
                    Route::get("/{$resource}/{id}", 'handle')->defaults('resource', $resource)->name("{$resource}.show");
                    Route::match(['put', 'patch'], "/{$resource}/{id}", 'handle')->defaults('resource', $resource)->name("{$resource}.update");
                    Route::delete("/{$resource}/{id}", 'handle')->defaults('resource', $resource)->name("{$resource}.destroy");
                }

                Route::get('/seo', 'handle')->defaults('resource', 'seo')->name('seo.index');
                Route::put('/seo', 'handle')->defaults('resource', 'seo')->name('seo.update');
                Route::get('/settings', 'handle')->defaults('resource', 'settings')->name('settings.index');
                Route::put('/settings', 'handle')->defaults('resource', 'settings')->name('settings.update');
            });
    });
});
