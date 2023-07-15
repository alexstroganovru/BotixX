<?php

declare(strict_types=1);

namespace Modules\UserTeam\Repositories;

use App\Repositories\BaseRepository;
use Modules\UserTeam\Contracts\Data\CreateTeamRequestContract;
use Modules\UserTeam\Contracts\Repository\TeamParticipantRepositoryContract;
use Modules\UserTeam\Contracts\Repository\TeamRepositoryContract;
use Modules\UserTeam\Data\Team\CreateTeamRequest;
use Modules\UserTeam\Data\Team\CreateTeamRequestByTelegram;
use Modules\UserTeam\Entities\Team;
use Modules\UserTeam\Enums\TeamProviderEnum;
use Modules\UserTeam\Exceptions\TeamNotFound;

final readonly class TeamRepository extends BaseRepository implements TeamRepositoryContract
{
    public function __construct(
        public TeamParticipantRepositoryContract $participant,
    ) {
    }

    public static function default(): self
    {
        $participantRepository = new TeamParticipantRepository();

        return new self(
            participant: $participantRepository,
        );
    }

    public function findBy(string|Team $team): Team
    {
        if ($team instanceof Team) {
            return $this->findByEntity($team);
        }

        return $this->findById($team);
    }

    public function findById(string $teamId): Team
    {
        return Team::query()->findOr($teamId, static fn () => throw new TeamNotFound());
    }

    public function findByEntity(Team $team): Team
    {
        return $team;
    }

    public function findByProviderId(string $providerId, TeamProviderEnum $provider): Team
    {
        return Team::query()->where([
            'provider' => $provider,
            'provider_id' => $providerId,
        ])->firstOr(static fn () => throw new TeamNotFound());
    }

    public function findByTelegramId(string $telegramId): Team
    {
        return $this->findByProviderId($telegramId, TeamProviderEnum::TELEGRAM_BOT);
    }

    public function createByDefault(array|CreateTeamRequestContract $data): Team
    {
        is_array($data) && $data = CreateTeamRequest::from($data);

        return $this->_createBy($data);
    }

    public function createByTelegram(array|CreateTeamRequestByTelegram $data): Team
    {
        is_array($data) && $data = CreateTeamRequestByTelegram::from($data);

        return $this->_createBy($data);
    }

    private function _createBy(CreateTeamRequestContract $data): Team
    {
        return Team::query()->create($data->toArray());
    }
}
