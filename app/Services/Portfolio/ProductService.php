<?php

declare(strict_types=1);

namespace App\Services\Portfolio;

use App\Models\DigitalProduct;
use App\Services\System\ActivityLogService;
use App\Services\System\InvalidatesPortfolioCache;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductService
{
    use InvalidatesPortfolioCache;

    public function __construct(
        private readonly ActivityLogService $activityLogs,
    ) {}

    public function list(bool $publicOnly = false): Collection
    {
        return DigitalProduct::query()
            ->when($publicOnly, fn ($query) => $query->whereIn('status', ['published', 'coming_soon']))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): DigitalProduct
    {
        return DB::transaction(function () use ($data): DigitalProduct {
            $data['slug'] = $data['slug'] ?? Str::slug((string) $data['title']);
            $product = DigitalProduct::create($data);

            $this->activityLogs->record('Added product', $product->title, 'fa-solid fa-bag-shopping', 'lime');
            $this->invalidatePortfolioCache();

            return $product;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(DigitalProduct $product, array $data): DigitalProduct
    {
        return DB::transaction(function () use ($product, $data): DigitalProduct {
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
}
