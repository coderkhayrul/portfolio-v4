<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\Blog\PostService;
use App\Services\Portfolio\CategoryTagService;
use Illuminate\View\View;

class PostController extends Controller
{
    public function __construct(
        private readonly PostService $posts,
        private readonly CategoryTagService $categoryTags,
    ) {}

    public function index(): View
    {
        return view('admin.posts.index', [
            'posts' => $this->posts->paginate([], 50),
            'categories' => $this->categoryTags->listCategories('post'),
            'stats' => $this->posts->stats(),
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.create', [
            'categories' => $this->categoryTags->listCategories('post'),
            'tags' => $this->categoryTags->listTags(),
        ]);
    }

    public function edit(Post $post): View
    {
        $post->load(['category', 'tags']);

        return view('admin.posts.edit', [
            'post' => $post,
            'categories' => $this->categoryTags->listCategories('post'),
            'tags' => $this->categoryTags->listTags(),
        ]);
    }
}
