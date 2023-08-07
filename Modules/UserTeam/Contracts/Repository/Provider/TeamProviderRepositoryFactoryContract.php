<?php

declare(strict_types=1);

namespace Modules\UserTeam\Contracts\Repository\Provider;

use Modules\UserTeam\Enums\Team\TeamProviderEnum;

interface TeamProviderRepositoryFactoryContract
{
    public function withProvider(TeamProviderEnum $provider): self;

    public function make(): TeamProviderRepositoryContract;
}
