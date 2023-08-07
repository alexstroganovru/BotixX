<?php

declare(strict_types=1);

namespace Modules\UserTeam\Contracts\Repository\Provider;

use Modules\UserTeam\Enums\Team\TeamProviderEnum;

interface TeamProviderManagerContract
{
    public static function provider(TeamProviderEnum $provider): TeamProviderRepositoryContract;

    public static function factory(): TeamProviderRepositoryFactoryContract;
}
