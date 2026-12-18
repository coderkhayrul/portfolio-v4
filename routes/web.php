<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ErrorPageController as AdminErrorPageController;
use App\Http\Controllers\Admin\HireController as AdminHireController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\HireController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\NewsletterUnsubscribeController;
use App\Http\Controllers\Frontend\PageController as FrontendPageController;
use App\Http\Controllers\Frontend\ProjectController;
use App\Http\Controllers\Frontend\ResumeController;
use App\Http\Controllers\Frontend\ServiceController;
use App\Http\Controllers\Frontend\ShopController;
use App\Http\Controllers\Frontend\SitemapController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Portfolio Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{slug}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/hire-me', [HireController::class, 'index'])->name('hire-me');
Route::get('/page/{slug}', [FrontendPageController::class, 'show'])->name('pages.custom');
Route::get('/newsletter/unsubscribe/{token}', NewsletterUnsubscribeController::class)->name('newsletter.unsubscribe');
Route::get('/resume/download', [ResumeController::class, 'download'])->name('resume.download');
Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

/*
|--------------------------------------------------------------------------
| Authenticated Admin Web Routes (/admin/*)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function (): void {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'throttle:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::controller(AdminProjectController::class)
            ->prefix('projects')
            ->name('projects.')
            ->group(function (): void {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::get('/{project}/edit', 'edit')->name('edit');
            });

        Route::controller(AdminPostController::class)
            ->prefix('posts')
            ->name('posts.')
            ->group(function (): void {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::get('/{post}/edit', 'edit')->name('edit');
            });

        Route::controller(AdminPageController::class)
            ->prefix('pages')
            ->name('pages.')
            ->group(function (): void {
                Route::get('/', 'index')->name('index');
                Route::get('/{page}/edit', 'edit')->name('edit');
            });

        Route::controller(AdminServiceController::class)
            ->prefix('services')
            ->name('services.')
            ->group(function (): void {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::get('/{service}/edit', 'edit')->name('edit');
            });

        Route::controller(ModuleController::class)->group(function (): void {
            Route::get('/taxonomies', 'taxonomies')->name('taxonomies.index');
            Route::get('/experiences', 'experiences')->name('experiences.index');
            Route::get('/skills', 'skills')->name('skills.index');
            Route::get('/repositories', 'repositories')->name('repositories.index');
            Route::get('/products', 'products')->name('products.index');
            Route::get('/messages', 'messages')->name('messages.index');
            Route::get('/comments', 'comments')->name('comments.index');
            Route::get('/subscribers', 'subscribers')->name('subscribers.index');
            Route::get('/media', 'media')->name('media.index');
            Route::get('/seo', 'seo')->name('seo.index');
            Route::get('/profile', 'profile')->name('profile.edit');
            Route::get('/settings', 'settings')->name('settings.index');
        });

        Route::controller(AdminErrorPageController::class)
            ->prefix('error-pages')
            ->name('error-pages.')
            ->group(function (): void {
                Route::get('/', 'index')->name('index');
                Route::get('/{code}/preview', 'preview')->whereNumber('code')->name('preview');
            });

        Route::get('/hire', [AdminHireController::class, 'index'])->name('hire.index');
    });

require __DIR__.'/auth.php';
