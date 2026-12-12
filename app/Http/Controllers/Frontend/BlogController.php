<?php

declare(strict_types=1);

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\Blog\PostService;
use App\Services\Portfolio\CategoryTagService;
use App\Services\System\PageService;
use App\Services\System\SettingService;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly PageService $pages,
        private readonly PostService $posts,
        private readonly CategoryTagService $categoryTags,
    ) {}

    public function index(): View
    {
        $featuredPost = $this->posts->featured();

        return view('frontend.blog', [
            'settings' => $this->settings->keyValueMap(),
            'page' => $this->pages->findBySlug('blog'),
            'featuredPost' => $featuredPost,
            'posts' => $this->posts->paginate([], 50, publicOnly: true)->getCollection(),
            'categories' => $this->categoryTags->listCategories('post'),
            'popularPosts' => $this->posts->popular(3),
            'tags' => $this->categoryTags->listTags(),
        ]);
    }

    public function show(string $slug): View
    {
        $post = $this->posts->findBySlug($slug, publicOnly: true);
        $this->posts->incrementViews($post);
        $links = $this->posts->relatedAndAdjacent($post);

        return view('frontend.blog-details', [
            'settings' => $this->settings->keyValueMap(),
            'post' => $post,
            'popularPosts' => $this->posts->popular(3, $post->id),
            'previousPost' => $links['previous'],
            'nextPost' => $links['next'],
            'relatedPosts' => $links['related'],
        ]);
    }
}
