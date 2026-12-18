<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ErrorPage;
use App\Services\ErrorPageService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class ErrorPageSeeder extends Seeder
{
    public function run(): void
    {
        foreach (ErrorPageService::defaults() as $data) {
            ErrorPage::updateOrCreate(
                ['code' => $data['code']],
                $data
            );
        }

        Cache::forget(ErrorPageService::CACHE_KEY);
    }
}
