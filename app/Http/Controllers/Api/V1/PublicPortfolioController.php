<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\DigitalProductResource;
use App\Http\Resources\V1\ExperienceResource;
use App\Http\Resources\V1\FaqResource;
use App\Http\Resources\V1\GithubRepoResource;
use App\Http\Resources\V1\PageResource;
use App\Http\Resources\V1\PostResource;
use App\Http\Resources\V1\ProjectResource;
use App\Http\Resources\V1\ServicePlanResource;
use App\Http\Resources\V1\ServiceResource;
use App\Http\Resources\V1\SkillResource;
use App\Services\Blog\PostService;
use App\Services\Career\ServiceOfferingService;
use App\Services\Engagement\AnalyticsService;
use App\Services\Portfolio\ProductService;
use App\Services\Portfolio\ProjectService;
use App\Services\Portfolio\RepositoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PublicPortfolioController extends Controller
{
    public function __construct(
        private readonly AnalyticsService $analytics,
        private readonly ServiceOfferingService $services,
        private readonly ProjectService $projects,
        private readonly PostService $posts,
        private readonly ProductService $products,
        private readonly RepositoryService $repositories,
    ) {}

    public function health(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'version' => 'v1',
        ]);
    }

    public function portfolio(): JsonResponse
    {
        $payload = $this->analytics->homePortfolioPayload();

        return response()->json([
            'settings' => $payload['settings'],
            'pages' => PageResource::collection($payload['pages']->values()),
            'services' => ServiceResource::collection($payload['services']),
            'skills' => SkillResource::collection($payload['skills']),
            'experiences' => ExperienceResource::collection($payload['experiences']),
            'flagship_project' => $payload['flagship_project'] ? new ProjectResource($payload['flagship_project']) : null,
            'projects' => ProjectResource::collection($payload['projects']),
            'repositories' => GithubRepoResource::collection($payload['repositories']),
            'products' => DigitalProductResource::collection($payload['products']),
            'posts' => PostResource::collection($payload['posts']),
        ]);
    }

    public function services(): AnonymousResourceCollection
    {
        return ServiceResource::collection($this->services->list(activeOnly: true));
    }

    public function plans(): AnonymousResourceCollection
    {
        return ServicePlanResource::collection($this->services->listPlans(activeOnly: true));
    }

    public function faqs(Request $request): AnonymousResourceCollection
    {
        return FaqResource::collection(
            $this->services->listFaqs($request->query('group'), activeOnly: true)
        );
    }

    public function projects(Request $request): AnonymousResourceCollection
    {
        $paginator = $this->projects->paginate(
            filters: $request->only(['category', 'search', 'sort']),
            perPage: $request->integer('per_page', 12),
            publicOnly: true,
        );

        return ProjectResource::collection($paginator);
    }

    public function projectShow(string $slug): ProjectResource
    {
        return new ProjectResource($this->projects->findBySlug($slug, publicOnly: true));
    }

    public function posts(Request $request): AnonymousResourceCollection
    {
        $paginator = $this->posts->paginate(
            filters: $request->only(['category', 'tag', 'search']),
            perPage: $request->integer('per_page', 9),
            publicOnly: true,
        );

        return PostResource::collection($paginator);
    }

    public function postShow(string $slug): PostResource
    {
        return new PostResource($this->posts->findBySlug($slug, publicOnly: true));
    }

    public function products(): AnonymousResourceCollection
    {
        return DigitalProductResource::collection($this->products->list(publicOnly: true));
    }

    public function repositories(): AnonymousResourceCollection
    {
        return GithubRepoResource::collection($this->repositories->list(featuredOnly: true));
    }
}
