<?php

declare(strict_types=1);

namespace App\Services\Career;

use App\Models\Faq;
use App\Models\Service;
use App\Models\ServicePlan;
use App\Services\System\ActivityLogService;
use App\Services\System\InvalidatesPortfolioCache;
use App\Services\System\MediaService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ServiceOfferingService
{
    use InvalidatesPortfolioCache;

    public function __construct(
        private readonly ActivityLogService $activityLogs,
        private readonly MediaService $media,
    ) {}

    public function list(bool $activeOnly = false): Collection
    {
        return Service::query()
            ->when($activeOnly, fn ($query) => $query->where('is_active', true))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, ?UploadedFile $coverFile = null): Service
    {
        return DB::transaction(function () use ($data, $coverFile): Service {
            $data = $this->handleUploadAndPriceLabel($data, $coverFile);
            $data['slug'] = ! empty($data['slug']) ? (string) $data['slug'] : Str::slug((string) $data['title']);
            $service = Service::create($data);

            $this->activityLogs->record('Added service', $service->title, 'fa-solid fa-layer-group', 'lime');
            $this->invalidatePortfolioCache();

            return $service;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Service $service, array $data, ?UploadedFile $coverFile = null): Service
    {
        return DB::transaction(function () use ($service, $data, $coverFile): Service {
            $data = $this->handleUploadAndPriceLabel($data, $coverFile, $service);
            $service->update($data);

            $this->activityLogs->record('Updated service', $service->title, 'fa-solid fa-layer-group', 'sky');
            $this->invalidatePortfolioCache();

            return $service->refresh();
        });
    }

    public function delete(Service $service): void
    {
        DB::transaction(function () use ($service): void {
            $title = $service->title;
            $service->delete();

            $this->activityLogs->record('Deleted service', $title, 'fa-regular fa-trash-can', 'rose');
            $this->invalidatePortfolioCache();
        });
    }

    public function listPlans(bool $activeOnly = false): Collection
    {
        return ServicePlan::query()
            ->when($activeOnly, fn ($q) => $q->where('is_active', true))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createPlan(array $data): ServicePlan
    {
        return DB::transaction(function () use ($data): ServicePlan {
            $plan = ServicePlan::create($data);
            $this->activityLogs->record('Added plan', $plan->name, 'fa-solid fa-tags', 'lime');
            $this->invalidatePortfolioCache();

            return $plan;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updatePlan(ServicePlan $plan, array $data): ServicePlan
    {
        return DB::transaction(function () use ($plan, $data): ServicePlan {
            $plan->update($data);
            $this->activityLogs->record('Updated plan', $plan->name, 'fa-solid fa-tags', 'sky');
            $this->invalidatePortfolioCache();

            return $plan->refresh();
        });
    }

    public function deletePlan(ServicePlan $plan): void
    {
        DB::transaction(function () use ($plan): void {
            $name = $plan->name;
            $plan->delete();
            $this->activityLogs->record('Deleted plan', $name, 'fa-regular fa-trash-can', 'rose');
            $this->invalidatePortfolioCache();
        });
    }

    public function listFaqs(?string $group = null, bool $activeOnly = false): Collection
    {
        return Faq::query()
            ->when($group !== null && $group !== '', fn ($q) => $q->where('group', $group))
            ->when($activeOnly, fn ($q) => $q->where('is_active', true))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createFaq(array $data): Faq
    {
        return DB::transaction(function () use ($data): Faq {
            $faq = Faq::create($data);
            $this->activityLogs->record('Added FAQ', Str::limit($faq->question, 40), 'fa-regular fa-circle-question', 'lime');
            $this->invalidatePortfolioCache();

            return $faq;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateFaq(Faq $faq, array $data): Faq
    {
        return DB::transaction(function () use ($faq, $data): Faq {
            $faq->update($data);
            $this->activityLogs->record('Updated FAQ', Str::limit($faq->question, 40), 'fa-regular fa-circle-question', 'sky');
            $this->invalidatePortfolioCache();

            return $faq->refresh();
        });
    }

    public function deleteFaq(Faq $faq): void
    {
        DB::transaction(function () use ($faq): void {
            $q = Str::limit($faq->question, 40);
            $faq->delete();
            $this->activityLogs->record('Deleted FAQ', $q, 'fa-regular fa-trash-can', 'rose');
            $this->invalidatePortfolioCache();
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function handleUploadAndPriceLabel(array $data, ?UploadedFile $coverFile, ?Service $existing = null): array
    {
        unset($data['cover']);

        if ($coverFile !== null) {
            $uploaded = $this->media->upload($coverFile, (string) ($data['title'] ?? $existing?->title ?? 'Service cover'), 'media', 'Uploads');
            $data['cover_image'] = $uploaded->file_path;
        }

        if (isset($data['price']) && empty($data['price_label'])) {
            $unit = $data['price_unit'] ?? $existing?->price_unit ?? 'one-time';
            $data['price_label'] = 'From $'.number_format((float) $data['price'], 0).' · '.$unit;
        }

        return $data;
    }
}
