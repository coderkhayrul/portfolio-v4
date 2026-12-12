<?php

declare(strict_types=1);

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\Portfolio\CategoryTagService;
use App\Services\Portfolio\ProjectService;
use App\Services\System\PageService;
use App\Services\System\SettingService;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly PageService $pages,
        private readonly ProjectService $projects,
        private readonly CategoryTagService $categoryTags,
    ) {}

    public function index(): View
    {
        return view('frontend.projects', [
            'settings' => $this->settings->keyValueMap(),
            'page' => $this->pages->findBySlug('projects'),
            'flagshipProject' => $this->projects->flagship(),
            'projects' => $this->projects->paginate([], 50, publicOnly: true)->getCollection(),
            'categories' => $this->categoryTags->listCategories('project'),
        ]);
    }

    public function show(string $slug): View
    {
        $project = $this->projects->findBySlug($slug, publicOnly: true);
        $links = $this->projects->relatedAndAdjacent($project);

        return view('frontend.project-details', [
            'settings' => $this->settings->keyValueMap(),
            'project' => $project,
            'previousProject' => $links['previous'],
            'nextProject' => $links['next'],
            'relatedProjects' => $links['related'],
        ]);
    }
}
