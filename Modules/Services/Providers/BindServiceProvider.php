<?php

declare(strict_types=1);

namespace Modules\Services\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Modules\Services\Contracts\Repository\ServiceRepositoryContract;
use Modules\Services\Repositories\ServiceRepository;

final class BindServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->repositories();

        $this->services();
    }

    private function repositories(): void
    {
        $repository = ServiceRepository::default();

        $this->app->bind(ServiceRepositoryContract::class, static fn () => $repository);
    }

    private function services(): void
    {
    }
}
