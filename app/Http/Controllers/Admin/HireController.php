<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Hire\HireInquiryService;
use App\Services\Hire\HireService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HireController extends Controller
{
    public function __construct(
        private readonly HireService $hire,
        private readonly HireInquiryService $inquiries,
    ) {}

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $payload = $this->hire->publicPayload();

        return view('admin.hire.index', [
            'inquiries' => $this->inquiries->paginate(is_string($status) ? $status : null, 20),
            'activeStatus' => is_string($status) ? $status : 'all',
            'newCount' => $this->inquiries->countNew(),
            'packages' => $this->hire->listPackages(),
            'hireSettings' => $payload['settings'],
            'faqs' => $payload['faqs'],
        ]);
    }
}
