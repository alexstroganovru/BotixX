<?php

declare(strict_types=1);

namespace Modules\UserTeam\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\User\Entities\User\User;
use Modules\UserTeam\Contracts\Repository\TeamParticipantRepositoryContract;
use Modules\UserTeam\Entities\Team\Participant\TeamParticipant;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantRoleEnum;
use Modules\UserTeam\Enums\Team\TeamTypeEnum;
use Modules\UserTeam\Exceptions\Model\Team\Participant\TeamParticipantNotCreated;
use Throwable;

final readonly class TeamParticipantRepository extends BaseRepository implements TeamParticipantRepositoryContract
{
    public function addNew(Team $team, User $user): TeamParticipant
    {
        try {
            $request = [
                'user_id' => $user->getKey(),
                'role' => $team->data->type === TeamTypeEnum::P2P ?
                    TeamParticipantRoleEnum::OWNER : $team->data->default_role,
            ];

            return DB::transaction(static fn (): TeamParticipant => $team->participant()->create($request));
        } catch (Throwable $e) {
            report($e);
            throw new TeamParticipantNotCreated();
        }
    }
}
