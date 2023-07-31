<?php

declare(strict_types=1);

namespace Modules\UserTeam\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\UserTeam\Contracts\Data\Team\CreateTeamDataRequestContract;
use Modules\UserTeam\Contracts\Repository\TeamDataRepositoryContract;
use Modules\UserTeam\Data\Team\CreateTeamDataRequest;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Entities\Team\TeamData;
use Modules\UserTeam\Exceptions\Model\Team\TeamDataNotCreated;
use Throwable;

final readonly class TeamDataRepository extends BaseRepository implements TeamDataRepositoryContract
{
    public function create(Team $team, array|CreateTeamDataRequestContract $request): TeamData
    {
        is_array($request) && $request = CreateTeamDataRequest::from($request);

        try {
            return DB::transaction(static fn (): TeamData => $team->data()->create($request->toArray()));
        } catch (Throwable $e) {
            report($e);
            throw new TeamDataNotCreated();
        }
    }
}
