<?php

declare(strict_types=1);

namespace Modules\UserTeam\Repositories\Providers;

use DB;
use Modules\UserTeam\Contracts\Data\Team\CreateTeamRequestContract;
use Modules\UserTeam\Contracts\Data\Team\CreateTeamWithDataRequestContract;
use Modules\UserTeam\Contracts\Repository\Provider\TeamProviderRepositoryContract;
use Modules\UserTeam\Data\Team\CreateTeamDataRequest;
use Modules\UserTeam\Data\Team\CreateTeamRequest;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\TeamProviderEnum;
use Modules\UserTeam\Exceptions\Model\Team\TeamNotCreated;
use Modules\UserTeam\Exceptions\Model\Team\TeamNotFound;
use Throwable;

abstract class AbstractRepositoryProvider implements TeamProviderRepositoryContract
{
    public TeamProviderEnum $provider;

    public function exists(int|string $value): bool
    {
        return Team::query()->where([
            'provider' => $this->provider,
            'provider_id' => $value,
        ])->exists();
    }

    public function find(int|string $value): Team
    {
        return Team::query()->where([
            'provider' => $this->provider,
            'provider_id' => $value,
        ])->firstOr(static fn () => throw new TeamNotFound());
    }

    public function create(array|CreateTeamRequestContract $request): Team
    {
        try {
            return DB::transaction(static fn (): Team => Team::query()->create($request->toArray()));
        } catch (Throwable $e) {
            report($e);
            throw new TeamNotCreated();
        }
    }

    public function createWithData(array|CreateTeamWithDataRequestContract $request): Team
    {
        try {
            return DB::transaction(function () use ($request): Team {
                $user = $this->create(CreateTeamRequest::from($request));

                $user->data()->create(CreateTeamDataRequest::from($request)->toArray());

                return $user;
            });
        } catch (Throwable) {
            throw new TeamNotCreated();
        }
    }
}
