<?php

declare(strict_types=1);

namespace Modules\UserTeam\Contracts\Repository\Trait;

use Modules\UserTeam\Contracts\Data\Team\CreateTeamRequestContract;
use Modules\UserTeam\Contracts\Data\Team\CreateTeamWithDataRequestContract;
use Modules\UserTeam\Contracts\Repository\Provider\TeamProviderRepositoryContract;
use Modules\UserTeam\Data\Team\Provider\Telegram\CreateTeamByTelegramRequest;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\TeamProviderEnum;

interface HasProviders
{
    public function existsByProvider(string|TeamProviderEnum $provider, int|string $id): bool;

    public function existsByTelegram(int $telegramId): bool;

    public function findByProvider(string|TeamProviderEnum $provider, int|string $value): Team;

    public function findByTelegram(int $telegramId): Team;

    public function createByProvider(
        string|TeamProviderEnum $provider,
        array|CreateTeamRequestContract $request,
    ): Team;

    public function createByTelegram(array|CreateTeamByTelegramRequest $request): Team;

    public function createWithDataByProvider(
        string|TeamProviderEnum $provider,
        array|CreateTeamWithDataRequestContract $request,
    ): Team;

    public function createWithDataByTelegram(array|CreateTeamWithDataRequestContract $request): Team;

    public function provider(string|TeamProviderEnum $provider): TeamProviderRepositoryContract;
}
