<?php

declare(strict_types=1);

namespace Modules\UserTeam\Repositories\Providers;

use Modules\UserTeam\Contracts\Repository\Provider\TeamProviderManagerContract;
use Modules\UserTeam\Contracts\Repository\Provider\TeamProviderRepositoryContract;
use Modules\UserTeam\Contracts\Repository\Provider\TeamProviderRepositoryFactoryContract;
use Modules\UserTeam\Enums\Team\TeamProviderEnum;

final class TeamProviderManager implements TeamProviderManagerContract
{
    public static function provider(TeamProviderEnum $provider): TeamProviderRepositoryContract
    {
        return self::factory()
            ->withProvider($provider)
            ->make();
    }

    public static function factory(): TeamProviderRepositoryFactoryContract
    {
        return new TeamProviderRepositoryFactory();
    }
}
