<?php

declare(strict_types=1);

namespace Modules\UserTeam\Contracts\Repository;

use Modules\UserTeam\Contracts\Data\CreateTeamRequestContract;
use Modules\UserTeam\Entities\Team;
use Modules\UserTeam\Enums\TeamProviderEnum;

interface TeamRepositoryContract
{
    public function findBy(string|Team $team): Team;

    public function findById(string $teamId): Team;

    public function findByEntity(Team $team): Team;

    public function findByProviderId(string $providerId, TeamProviderEnum $provider): Team;

    public function findByTelegramId(string $telegramId): Team;

    public function create(array|CreateTeamRequestContract $data): Team;
}
