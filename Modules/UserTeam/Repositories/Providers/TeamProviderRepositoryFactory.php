<?php

declare(strict_types=1);

namespace Modules\UserTeam\Repositories\Providers;

use Modules\UserTeam\Contracts\Repository\Provider\TeamProviderRepositoryContract;
use Modules\UserTeam\Contracts\Repository\Provider\TeamProviderRepositoryFactoryContract;
use Modules\UserTeam\Enums\Team\TeamProviderEnum;
use Modules\UserTeam\Exceptions\TeamProviderNotInit;

final class TeamProviderRepositoryFactory implements TeamProviderRepositoryFactoryContract
{
    private TeamProviderEnum $provider;

    public function withProvider(TeamProviderEnum $provider): self
    {
        $this->provider = $provider;

        return $this;
    }

    public function make(): TeamProviderRepositoryContract
    {
        return match ($this->provider) {
            TeamProviderEnum::TELEGRAM_BOT => $this->makeTelegramProvider(),
            default => throw new TeamProviderNotInit(),
        };
    }

    private function makeTelegramProvider(): TeamTelegramProviderRepository
    {
        return app()->make(TeamTelegramProviderRepository::class);
    }
}
