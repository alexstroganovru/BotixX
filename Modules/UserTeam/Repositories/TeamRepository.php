<?php

declare(strict_types=1);

namespace Modules\UserTeam\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\UserTeam\Contracts\Data\Team\AddTeamLogRequestContract;
use Modules\UserTeam\Contracts\Data\Team\CreateTeamRequestContract;
use Modules\UserTeam\Contracts\Data\Team\CreateTeamWithDataRequestContract;
use Modules\UserTeam\Contracts\Repository\TeamDataRepositoryContract;
use Modules\UserTeam\Contracts\Repository\TeamLogRepositoryContract;
use Modules\UserTeam\Contracts\Repository\TeamParticipantRepositoryContract;
use Modules\UserTeam\Contracts\Repository\TeamRepositoryContract;
use Modules\UserTeam\Contracts\Repository\Trait\HasProviders;
use Modules\UserTeam\Contracts\Repository\Trait\HasStatus;
use Modules\UserTeam\Data\Team\CreateTeamDataRequest;
use Modules\UserTeam\Data\Team\CreateTeamRequest;
use Modules\UserTeam\Data\Team\CreateTeamWithDataRequest;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Entities\Team\TeamLog;
use Modules\UserTeam\Exceptions\Model\Team\TeamNotCreated;
use Modules\UserTeam\Exceptions\Model\Team\TeamNotFound;
use Modules\UserTeam\Repositories\Traits\HasProviders as HasProvidersTrait;
use Modules\UserTeam\Repositories\Traits\HasStatus as HasStatusTrait;
use Throwable;

final readonly class TeamRepository extends BaseRepository implements HasProviders, HasStatus, TeamRepositoryContract
{
    use HasProvidersTrait;
    use HasStatusTrait;

    public function __construct(
        public TeamParticipantRepositoryContract $participant,
        public TeamDataRepositoryContract $data,
        public TeamLogRepositoryContract $log,
    ) {
    }

    public function participant(): TeamParticipantRepositoryContract
    {
        return $this->participant;
    }

    public function data(): TeamDataRepositoryContract
    {
        return $this->data;
    }

    public function log(): TeamLogRepositoryContract
    {
        return $this->log;
    }

    // ---

    public function existsBy(string|Team $team): bool
    {
        if ($team instanceof Team) {
            return $this->existsByEntity($team);
        }

        return $this->existsById($team);
    }

    public function existsById(string $teamId): bool
    {
        return Team::query()->whereKey($teamId)->exists();
    }

    public function existsByEntity(Team $team): bool
    {
        return $this->existsById($team->getKey());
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
        return $this->findById($team->getKey());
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

                $this->data()->create($team, CreateTeamDataRequest::from($request));

                return $team->fresh();
            });
        } catch (Throwable) {
            throw new TeamNotCreated();
        }
    }

    public function addLog(Team $team, array|AddTeamLogRequestContract $request): ?TeamLog
    {
        return $this->log()->add($team, $request);
    }
}
