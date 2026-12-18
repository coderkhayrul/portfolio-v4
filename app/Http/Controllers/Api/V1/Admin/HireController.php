<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\StoreHirePackageRequest;
use App\Http\Requests\V1\Admin\UpdateHireInquiryRequest;
use App\Http\Requests\V1\Admin\UpdateHireSettingsRequest;
use App\Http\Resources\V1\HireInquiryResource;
use App\Http\Resources\V1\HirePackageResource;
use App\Models\HireInquiry;
use App\Models\HirePackage;
use App\Services\Hire\HireInquiryService;
use App\Services\Hire\HireService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HireController extends Controller
{
    public function __construct(
        private readonly HireService $hire,
        private readonly HireInquiryService $inquiries,
    ) {}

    public function packages(): AnonymousResourceCollection
    {
        return HirePackageResource::collection($this->hire->listPackages());
    }

    public function storePackage(StoreHirePackageRequest $request): JsonResponse
    {
        $package = $this->hire->createPackage($request->validated());

        return response()->json([
            'message' => 'Engagement package created.',
            'data' => new HirePackageResource($package),
        ], 201);
    }

    public function updatePackage(StoreHirePackageRequest $request, HirePackage $package): JsonResponse
    {
        $updated = $this->hire->updatePackage($package, $request->validated());

        return response()->json([
            'message' => 'Engagement package updated.',
            'data' => new HirePackageResource($updated),
        ]);
    }

    public function destroyPackage(HirePackage $package): JsonResponse
    {
        $this->hire->deletePackage($package);

        return response()->json([
            'message' => 'Engagement package deleted.',
        ]);
    }

    public function inquiries(Request $request): AnonymousResourceCollection
    {
        $status = $request->query('status');

        return HireInquiryResource::collection(
            $this->inquiries->paginate(is_string($status) ? $status : null, 20)
        );
    }

    public function updateInquiry(UpdateHireInquiryRequest $request, HireInquiry $inquiry): JsonResponse
    {
        $updated = $this->inquiries->update($inquiry, $request->validated());

        return response()->json([
            'message' => 'Inquiry updated.',
            'data' => new HireInquiryResource($updated),
        ]);
    }

    public function destroyInquiry(HireInquiry $inquiry): JsonResponse
    {
        $this->inquiries->delete($inquiry);

        return response()->json([
            'message' => 'Inquiry deleted.',
        ]);
    }

    public function downloadAttachment(HireInquiry $inquiry): StreamedResponse
    {
        return $this->inquiries->downloadAttachment($inquiry);
    }

    public function updateSettings(UpdateHireSettingsRequest $request): JsonResponse
    {
        $payload = $this->hire->updateSettings($request->validated());

        return response()->json([
            'message' => 'Hire Me page settings updated.',
            'data' => $payload,
        ]);
    }
}
