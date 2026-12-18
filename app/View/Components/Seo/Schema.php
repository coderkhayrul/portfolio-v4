<?php

declare(strict_types=1);

namespace App\View\Components\Seo;

use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Services\System\SchemaMarkupService;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Schema extends Component
{
    /**
     * @var array<int, array<string, mixed>>
     */
    public array $schemas;

    public function __construct(
        SchemaMarkupService $schemaService,
        public ?Page $page = null,
        public ?Post $post = null,
        public ?Project $project = null,
    ) {
        $this->schemas = $schemaService->buildForRequest($page, $post, $project);
    }

    public function render(): View
    {
        return view('components.seo.schema');
    }
}
