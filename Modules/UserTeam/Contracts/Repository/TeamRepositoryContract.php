<?php

declare(strict_types=1);

namespace Modules\UserTeam\Contracts\Repository;

use Modules\UserTeam\Data\Team\CreateTeamRequest;
use Modules\UserTeam\Data\Team\CreateTeamRequestByTelegram;
use Modules\UserTeam\Entities\Team;
use Modules\UserTeam\Enums\TeamProviderEnum;

interface TeamRepositoryContract
{
    public function findBy(string|Team $team): Team;

    public function findById(string $teamId): Team;

    public function findByEntity(Team $team): Team;

    public function findByProviderId(string $providerId, TeamProviderEnum $provider): Team;

    public function findByTelegramId(string $telegramId): Team;

    public function createByDefault(array|CreateTeamRequest $data): Team;

    public function createByTelegram(array|CreateTeamRequestByTelegram $data): Team;
}
