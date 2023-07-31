<?php

declare(strict_types=1);

namespace Modules\Services\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Modules\Services\Contracts\Repository\ServiceLogRepositoryContract;
use Modules\Services\Contracts\Repository\ServiceRepositoryContract;
use Modules\Services\Contracts\Repository\ServiceSettingRepositoryContract;
use Modules\Services\Contracts\Service\ServiceServiceContract;
use Modules\Services\Repositories\ServiceLogRepository;
use Modules\Services\Repositories\ServiceRepository;
use Modules\Services\Repositories\ServiceSettingRepository;
use Modules\Services\Services\Service\ServiceService;

final class BindServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->repositories();

        $this->services();
    }

    private function repositories(): void
    {
        $this->app->bind(ServiceLogRepositoryContract::class, ServiceLogRepository::class);

        $this->app->bind(ServiceSettingRepositoryContract::class, ServiceSettingRepository::class);
        $this->app->bind(ServiceRepositoryContract::class, ServiceRepository::class);
    }

    private function services(): void
    {
        $this->app->bind(ServiceServiceContract::class, ServiceService::class);
    }
}
