<?php

declare(strict_types=1);

namespace Modules\Task\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Modules\Task\Contracts\Repository\TaskDataRepositoryContract;
use Modules\Task\Contracts\Repository\TaskLogRepositoryContract;
use Modules\Task\Contracts\Repository\TaskRepositoryContract;
use Modules\Task\Contracts\Service\TaskServiceContract;
use Modules\Task\Repositories\TaskDataRepository;
use Modules\Task\Repositories\TaskLogRepository;
use Modules\Task\Repositories\TaskRepository;
use Modules\Task\Services\Task\TaskService;

final class BindServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->repositories();

        $this->services();
    }

    private function repositories(): void
    {
        $this->app->bind(TaskLogRepositoryContract::class, TaskLogRepository::class);
        $this->app->bind(TaskDataRepositoryContract::class, TaskDataRepository::class);
        $this->app->bind(TaskRepositoryContract::class, TaskRepository::class);
    }

    private function services(): void
    {
        $this->app->bind(TaskServiceContract::class, TaskService::class);
    }
}
