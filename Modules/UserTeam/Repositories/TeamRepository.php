<?php

declare(strict_types=1);

namespace Modules\UserTeam\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\UserTeam\Contracts\Data\Team\AddTeamLogRequestContract;
use Modules\UserTeam\Contracts\Data\Team\CreateTeamRequestContract;
use Modules\UserTeam\Contracts\Data\Team\CreateTeamWithDataRequestContract;
use Modules\UserTeam\Contracts\Repository\Provider\HasTelegramProvider;
use Modules\UserTeam\Contracts\Repository\TeamDataRepositoryContract;
use Modules\UserTeam\Contracts\Repository\TeamLogRepositoryContract;
use Modules\UserTeam\Contracts\Repository\TeamParticipantRepositoryContract;
use Modules\UserTeam\Contracts\Repository\TeamRepositoryContract;
use Modules\UserTeam\Data\Team\CreateTeamDataRequest;
use Modules\UserTeam\Data\Team\CreateTeamRequest;
use Modules\UserTeam\Data\Team\CreateTeamWithDataRequest;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Entities\Team\TeamLog;
use Modules\UserTeam\Exceptions\Model\Team\TeamNotCreated;
use Modules\UserTeam\Exceptions\Model\Team\TeamNotFound;
use Modules\UserTeam\Repositories\Traits\Provider\HasProviders;
use Throwable;

final readonly class TeamRepository extends BaseRepository implements HasTelegramProvider, TeamRepositoryContract
{
    use HasProviders;

    public function __construct(
        public TeamParticipantRepositoryContract $participant,
        public TeamDataRepositoryContract $data,
        public TeamLogRepositoryContract $log,
    ) {
    }

    public function findBy(int|string|Team $team): Team
    {
        if ($team instanceof Team) {
            return $this->findByEntity($team);
        }

        if (self::class instanceof HasTelegramProvider && is_int($team)) {
            return $this->findByTelegram($team);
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

    public function create(array|CreateTeamRequestContract $request): Team
    {
        is_array($request) && $request = CreateTeamRequest::from($request);

        try {
            return DB::transaction(static fn (): Team => Team::query()->create($request->toArray()));
        } catch (Throwable $e) {
            report($e);
            throw new TeamNotCreated();
        }
    }

    public function createWithData(array|CreateTeamWithDataRequestContract $request): Team
    {
        is_array($request) && $request = CreateTeamWithDataRequest::from($request);

        try {
            return DB::transaction(function () use ($request): Team {
                $team = $this->create(CreateTeamRequest::from($request->toArray()));

                $this->data->create($team, CreateTeamDataRequest::from($request));

                return $team;
            });
        } catch (Throwable) {
            throw new TeamNotCreated();
        }
    }

    public function addLog(Team $team, array|AddTeamLogRequestContract $request): ?TeamLog
    {
        return $this->log->add($team, $request);
    }
}
