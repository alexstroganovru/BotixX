<?php

declare(strict_types=1);

namespace Modules\Bot\Repositories;

use App\Repositories\BaseRepository;
use Modules\Bot\Contracts\Repository\BaseBotRepositoryContract;
use Modules\Bot\Contracts\Repository\BotRepositoryContract;
use Modules\User\Contracts\Repository\UserRepositoryContract;
use Modules\User\Entities\User\User;
use Modules\UserTeam\Contracts\Repository\TeamRepositoryContract;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Exceptions\Model\Team\Participant\TeamParticipantNotFound;

abstract readonly class AbstractBotRepository extends BaseRepository implements BaseBotRepositoryContract
{
    public function __construct(
        public BotRepositoryContract $bot,
        public UserRepositoryContract $user,
        public TeamRepositoryContract $team,
    ) {
    }

    public function bot(): BotRepositoryContract
    {
        return $this->bot;
    }

    public function user(): UserRepositoryContract
    {
        return $this->user;
    }

    public function team(): TeamRepositoryContract
    {
        return $this->team;
    }

    // ---

    public function identification(Team $team, User $user): Team
    {
        return Team::query()
            ->with([
                'participant' => static fn ($query) => $query->where('user_id', $user->getKey()),
                'data',
            ])
            ->whereHas('participant', static fn ($query) => $query->where('user_id', $user->getKey()))
            ->findOr($team->getKey(), static fn () => throw new TeamParticipantNotFound());
    }

    public function identificationAndAddParticipantIfNotFound(Team $team, User $user): Team
    {
        try {
            return $this->identification($team, $user);
        } catch (TeamParticipantNotFound) {
            $this->team()->participant()->attachUser($team, $user);

            return $this->identification($team, $user);
        }
    }
}
