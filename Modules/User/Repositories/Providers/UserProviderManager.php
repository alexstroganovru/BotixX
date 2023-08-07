<?php

declare(strict_types=1);

namespace Modules\User\Repositories\Providers;

use Modules\User\Contracts\Repository\Provider\UserProviderManagerContract;
use Modules\User\Contracts\Repository\Provider\UserProviderRepositoryContract;
use Modules\User\Contracts\Repository\Provider\UserProviderRepositoryFactoryContract;
use Modules\User\Enums\User\UserProviderEnum;

final class UserProviderManager implements UserProviderManagerContract
{
    public static function provider(UserProviderEnum $provider): UserProviderRepositoryContract
    {
        return self::factory()
            ->withProvider($provider)
            ->make();
    }

    public static function factory(): UserProviderRepositoryFactoryContract
    {
        return new UserProviderRepositoryFactory();
    }
}
