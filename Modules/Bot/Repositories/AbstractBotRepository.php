<?php

declare(strict_types=1);

namespace Modules\Bot\Repositories;

use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Builder;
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

    public function identification(Team $team, User $user): Team
    {
        return $team->with([
            'participant' => static fn (Builder $query): Builder => $query->where('user_id', $user->id),
            'data',
        ])->whereHas('participant')->firstOr(static fn () => throw new TeamParticipantNotFound());
    }
}
