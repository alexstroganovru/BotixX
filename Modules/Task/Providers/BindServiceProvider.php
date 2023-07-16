<?php

declare(strict_types=1);

namespace Modules\Task\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Modules\Task\Contracts\Repository\TaskDataRepositoryContract;
use Modules\Task\Contracts\Repository\TaskRepositoryContract;
use Modules\Task\Repositories\TaskRepository;

final class BindServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->repositories();

        $this->services();
    }

    private function repositories(): void
    {
        $repository = TaskRepository::default();

        $this->app->bind(TaskRepositoryContract::class, static fn () => $repository);
        $this->app->bind(TaskDataRepositoryContract::class, static fn () => $repository->data);
    }

    private function services(): void
    {
    }
}
