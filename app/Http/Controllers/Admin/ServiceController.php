<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Services\Career\ServiceOfferingService;
use App\Services\System\MediaService;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct(
        private readonly ServiceOfferingService $services,
        private readonly MediaService $media,
    ) {}

    public function index(): View
    {
        return view('admin.services.index', [
            'services' => $this->services->list(),
            'plans' => $this->services->listPlans(),
            'faqs' => $this->services->listFaqs(),
        ]);
    }

    public function create(): View
    {
        return view('admin.services.create', [
            'mediaItems' => $this->media->paginate(12, ['type' => 'image'])->items(),
            'nextOrder' => $this->services->list()->count() + 1,
        ]);
    }

    public function edit(Service $service): View
    {
        return view('admin.services.edit', [
            'service' => $service,
            'mediaItems' => $this->media->paginate(12, ['type' => 'image'])->items(),
        ]);
    }
}
