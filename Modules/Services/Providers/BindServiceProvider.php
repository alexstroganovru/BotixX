<?php

declare(strict_types=1);

namespace Modules\Services\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Modules\Services\Contracts\Repository\ServiceDataRepositoryContract;
use Modules\Services\Contracts\Repository\ServiceRepositoryContract;
use Modules\Services\Contracts\Service\ServiceServiceContract;
use Modules\Services\Repositories\ServiceDataRepository;
use Modules\Services\Repositories\ServiceRepository;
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
        $this->app->bind(ServiceDataRepositoryContract::class, ServiceDataRepository::class);
        $this->app->bind(ServiceRepositoryContract::class, ServiceRepository::class);
    }

    private function services(): void
    {
        $this->app->bind(ServiceServiceContract::class, ServiceService::class);
    }
}
