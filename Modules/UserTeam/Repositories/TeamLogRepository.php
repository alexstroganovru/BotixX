<?php

declare(strict_types=1);

namespace Modules\UserTeam\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\UserTeam\Contracts\Data\Team\AddTeamLogRequestContract;
use Modules\UserTeam\Contracts\Repository\TeamLogRepositoryContract;
use Modules\UserTeam\Data\Team\AddTeamLogRequest;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Entities\Team\TeamLog;
use Throwable;

final readonly class TeamLogRepository extends BaseRepository implements TeamLogRepositoryContract
{
    public function add(Team $team, array|AddTeamLogRequestContract $request): ?TeamLog
    {
        is_array($request) && $request = AddTeamLogRequest::from($request);

        try {
            return DB::transaction(static fn (): TeamLog => $team->log()->create($request->toArray()));
        } catch (Throwable $e) {
            report($e);
            return null;
        }
    }
}
