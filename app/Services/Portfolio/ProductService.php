<?php

declare(strict_types=1);

namespace App\Services\Portfolio;

use App\Models\DigitalProduct;
use App\Services\System\ActivityLogService;
use App\Services\System\InvalidatesPortfolioCache;
use App\Services\System\MediaService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductService
{
    use InvalidatesPortfolioCache;

    public function __construct(
        private readonly ActivityLogService $activityLogs,
        private readonly MediaService $media,
    ) {}

    public function list(bool $publicOnly = false): Collection
    {
        return DigitalProduct::query()
            ->when($publicOnly, fn ($query) => $query->whereIn('status', ['published', 'coming_soon', 'coming']))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, ?UploadedFile $thumbnailFile = null, ?UploadedFile $archiveFile = null): DigitalProduct
    {
        return DB::transaction(function () use ($data, $thumbnailFile, $archiveFile): DigitalProduct {
            $data = $this->handleUploads($data, $thumbnailFile, $archiveFile);
            $data['slug'] = ! empty($data['slug']) ? (string) $data['slug'] : Str::slug((string) $data['title']);
            $product = DigitalProduct::create($data);

            $this->activityLogs->record('Added product', $product->title, 'fa-solid fa-bag-shopping', 'lime');
            $this->invalidatePortfolioCache();

            return $product;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(DigitalProduct $product, array $data, ?UploadedFile $thumbnailFile = null, ?UploadedFile $archiveFile = null): DigitalProduct
    {
        return DB::transaction(function () use ($product, $data, $thumbnailFile, $archiveFile): DigitalProduct {
            $data = $this->handleUploads($data, $thumbnailFile, $archiveFile, $product);
            $product->update($data);

            $this->activityLogs->record('Updated product', $product->title, 'fa-solid fa-bag-shopping', 'sky');
            $this->invalidatePortfolioCache();

            return $product->refresh();
        });
    }

    public function delete(DigitalProduct $product): void
    {
        DB::transaction(function () use ($product): void {
            $title = $product->title;
            $product->delete();

            $this->activityLogs->record('Deleted product', $title, 'fa-regular fa-trash-can', 'rose');
            $this->invalidatePortfolioCache();
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function handleUploads(
        array $data,
        ?UploadedFile $thumbnailFile,
        ?UploadedFile $archiveFile,
        ?DigitalProduct $existing = null,
    ): array {
        unset($data['thumbnail_file'], $data['product_file']);

        if ($thumbnailFile !== null) {
            $uploaded = $this->media->upload($thumbnailFile, (string) ($data['title'] ?? $existing?->title ?? 'Product cover'), 'products', 'Products');
            $data['thumbnail'] = $uploaded->file_path;
        }

        if ($archiveFile !== null) {
            $stored = $this->media->upload($archiveFile, (string) ($data['title'] ?? $existing?->title ?? 'Product archive'), 'products', 'Products', 'local');
            $data['file_path'] = $stored->file_path;
        }

        return $data;
    }
}
