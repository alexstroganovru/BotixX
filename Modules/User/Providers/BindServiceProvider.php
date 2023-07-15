<?php

declare(strict_types=1);

namespace Modules\User\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Modules\User\Contracts\Repository\UserRepositoryContract;
use Modules\User\Repositories\UserRepository;

final class BindServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->repositories();

        $this->services();
    }

    private function repositories(): void
    {
        $repository = UserRepository::default();

        $this->app->bind(UserRepositoryContract::class, static fn () => $repository);
    }

    private function services(): void
    {
    }
}
