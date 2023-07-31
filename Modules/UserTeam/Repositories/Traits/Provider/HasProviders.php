<?php

declare(strict_types=1);

namespace Modules\UserTeam\Repositories\Traits\Provider;

use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\TeamProviderEnum;
use Modules\UserTeam\Exceptions\Model\Team\TeamNotFound;

trait HasProviders
{
    use ProviderTelegram;

    public function findByProviderId(int|string $providerId, TeamProviderEnum $provider): Team
    {
        return Team::query()->where([
            'provider' => $provider,
            'provider_id' => $providerId,
        ])->firstOr(static fn () => throw new TeamNotFound());
    }
}
