<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\Portfolio\CategoryTagService;
use App\Services\Portfolio\ProjectService;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(
        private readonly ProjectService $projects,
        private readonly CategoryTagService $categoryTags,
    ) {}

    public function index(): View
    {
        return view('admin.projects.index', [
            'projects' => $this->projects->paginate([], 20),
            'categories' => $this->categoryTags->listCategories('project'),
        ]);
    }

    public function create(): View
    {
        return view('admin.projects.create', [
            'categories' => $this->categoryTags->listCategories('project'),
            'tags' => $this->categoryTags->listTags(),
        ]);
    }

    public function edit(Project $project): View
    {
        $project->load(['category', 'tags']);

        return view('admin.projects.edit', [
            'project' => $project,
            'categories' => $this->categoryTags->listCategories('project'),
            'tags' => $this->categoryTags->listTags(),
        ]);
    }
}
