<?php

declare(strict_types=1);

namespace Modules\User\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Modules\User\Contracts\Repository\UserDataRepositoryContract;
use Modules\User\Contracts\Repository\UserRepositoryContract;
use Modules\User\Contracts\Repository\UserTeamRepositoryContract;
use Modules\User\Contracts\Service\UserServiceContract;
use Modules\User\Repositories\UserDataRepository;
use Modules\User\Repositories\UserRepository;
use Modules\User\Repositories\UserTeamRepository;
use Modules\User\Services\User\UserService;

final class BindServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->repositories();

        $this->services();
    }

    private function repositories(): void
    {
        $this->app->bind(UserDataRepositoryContract::class, UserDataRepository::class);
        $this->app->bind(UserTeamRepositoryContract::class, UserTeamRepository::class);
        $this->app->bind(UserRepositoryContract::class, UserRepository::class);
    }

    private function services(): void
    {
        $this->app->bind(UserServiceContract::class, UserService::class);
    }
}
