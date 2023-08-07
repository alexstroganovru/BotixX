<?php

declare(strict_types=1);

namespace Modules\User\Contracts\Repository\Provider;

use Modules\User\Enums\User\UserProviderEnum;

interface UserProviderManagerContract
{
    public static function provider(UserProviderEnum $provider): UserProviderRepositoryContract;

    public static function factory(): UserProviderRepositoryFactoryContract;
}
