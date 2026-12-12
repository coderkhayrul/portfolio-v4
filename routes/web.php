<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\AdminPageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Web\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Portfolio Routes
|--------------------------------------------------------------------------
*/
Route::controller(PageController::class)->group(function (): void {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/services', 'services')->name('services');
    Route::get('/projects', 'projects')->name('projects.index');
    Route::get('/projects/{slug}', 'projectDetails')->name('projects.show');
    Route::get('/blog', 'blog')->name('blog.index');
    Route::get('/blog/{slug}', 'blogDetails')->name('blog.show');
    Route::get('/shop', 'shop')->name('shop');
});

/*
|--------------------------------------------------------------------------
| Authenticated Admin Web Routes (/admin/*)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [AdminPageController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function (): void {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->controller(AdminPageController::class)
    ->group(function (): void {
        Route::get('/', 'dashboard')->name('dashboard');
        Route::get('/pages', 'module')->defaults('module', 'pages')->name('pages.index');
        Route::get('/services', 'module')->defaults('module', 'services')->name('services.index');
        Route::get('/projects', 'module')->defaults('module', 'projects')->name('projects.index');
        Route::get('/posts', 'module')->defaults('module', 'posts')->name('posts.index');
        Route::get('/taxonomies', 'module')->defaults('module', 'taxonomies')->name('taxonomies.index');
        Route::get('/experiences', 'module')->defaults('module', 'experiences')->name('experiences.index');
        Route::get('/skills', 'module')->defaults('module', 'skills')->name('skills.index');
        Route::get('/repositories', 'module')->defaults('module', 'repositories')->name('repositories.index');
        Route::get('/products', 'module')->defaults('module', 'products')->name('products.index');
        Route::get('/messages', 'module')->defaults('module', 'messages')->name('messages.index');
        Route::get('/comments', 'module')->defaults('module', 'comments')->name('comments.index');
        Route::get('/subscribers', 'module')->defaults('module', 'subscribers')->name('subscribers.index');
        Route::get('/media', 'module')->defaults('module', 'media')->name('media.index');
        Route::get('/seo', 'module')->defaults('module', 'seo')->name('seo.index');
        Route::get('/profile', 'module')->defaults('module', 'profile')->name('profile.edit');
        Route::get('/settings', 'module')->defaults('module', 'settings')->name('settings.index');
    });

require __DIR__.'/auth.php';
