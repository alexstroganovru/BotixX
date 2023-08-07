<?php

declare(strict_types=1);

namespace Modules\UserTeam\Repositories\Traits;

use Modules\UserTeam\Contracts\Data\Team\CreateTeamRequestContract;
use Modules\UserTeam\Contracts\Data\Team\CreateTeamWithDataRequestContract;
use Modules\UserTeam\Contracts\Repository\Provider\TeamProviderRepositoryContract;
use Modules\UserTeam\Data\Team\Provider\Telegram\CreateTeamByTelegramRequest;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\TeamProviderEnum;
use Modules\UserTeam\Repositories\Providers\TeamProviderManager;

trait HasProviders
{
    public function existsByProvider(string|TeamProviderEnum $provider, int|string $id): bool
    {
        return $this->provider($provider)->exists($id);
    }

    public function existsByTelegram(int $telegramId): bool
    {
        return $this->existsByProvider(TeamProviderEnum::TELEGRAM_BOT, $telegramId);
    }

    public function findByProvider(string|TeamProviderEnum $provider, int|string $value): Team
    {
        return $this->provider($provider)->find($value);
    }

    public function findByTelegram(int $telegramId): Team
    {
        return $this->findByProvider(TeamProviderEnum::TELEGRAM_BOT, $telegramId);
    }

    public function createByProvider(
        string|TeamProviderEnum $provider,
        array|CreateTeamRequestContract $request,
    ): Team {
        return $this->provider($provider)->create($request);
    }

    public function createByTelegram(array|CreateTeamByTelegramRequest $request): Team
    {
        return $this->createByProvider(TeamProviderEnum::TELEGRAM_BOT, $request);
    }

    public function createWithDataByProvider(
        string|TeamProviderEnum $provider,
        array|CreateTeamWithDataRequestContract $request,
    ): Team {
        return $this->provider($provider)->createWithData($request);
    }

    public function createWithDataByTelegram(array|CreateTeamWithDataRequestContract $request): Team
    {
        return $this->createWithDataByProvider(TeamProviderEnum::TELEGRAM_BOT, $request);
    }

    public function provider(string|TeamProviderEnum $provider): TeamProviderRepositoryContract
    {
        is_string($provider) && $provider = TeamProviderEnum::fromSlug($provider);

        return TeamProviderManager::provider($provider);
    }
}
