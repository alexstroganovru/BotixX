<?php

declare(strict_types=1);

namespace Modules\UserTeam\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\User\Entities\User\User;
use Modules\UserTeam\Contracts\Repository\TeamParticipantRepositoryContract;
use Modules\UserTeam\Contracts\Repository\Trait\HasParticipantStatus;
use Modules\UserTeam\Entities\Team\Participant\TeamParticipant;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Exceptions\Model\Team\Participant\TeamParticipantNotCreated;
use Modules\UserTeam\Exceptions\Model\Team\Participant\TeamParticipantNotDetach;
use Modules\UserTeam\Exceptions\Model\Team\Participant\TeamParticipantNotFound;
use Modules\UserTeam\Exceptions\Model\Team\Participant\TeamParticipantUserAlreadyAttach;
use Modules\UserTeam\Repositories\Traits\Participant\HasRoles;
use Modules\UserTeam\Repositories\Traits\Participant\HasStatus as HasStatusTrait;
use Throwable;

final readonly class TeamParticipantRepository extends BaseRepository implements HasParticipantStatus, TeamParticipantRepositoryContract
{
    use HasRoles;
    use HasStatusTrait;

    public function existsBy(Team $team, string|User|TeamParticipant $user): bool
    {
        if ($user instanceof User) {
            return $this->existsByUserEntity($team, $user);
        }

        if ($user instanceof TeamParticipant) {
            return $this->existsByParticipantEntity($team, $user);
        }

        return $team->participantList()->whereKey($user)->orWhere('user_id', $user)->exists();
    }

    public function existsByUser(Team $team, string|User $user): bool
    {
        if ($user instanceof User) {
            return $this->existsByUserEntity($team, $user);
        }

        if (isUuid($user)) {
            return $this->existsByUserId($team, $user);
        }

        return false;
    }

    public function existsByUserId(Team $team, string $userId): bool
    {
        return $team->participantList()->where('user_id', $userId)->exists();
    }

    public function existsByUserEntity(Team $team, User $user): bool
    {
        return $this->existsByUserId($team, $user->getKey());
    }

    public function existsByParticipant(Team $team, string|TeamParticipant $participant): bool
    {
        if ($participant instanceof TeamParticipant) {
            return $this->existsByParticipantEntity($team, $participant);
        }

        if (isUuid($participant)) {
            return $this->existsByParticipantId($team, $participant);
        }

        return false;
    }

    public function existsByParticipantId(Team $team, string $participantId): bool
    {
        return $team->participantList()->whereKey($participantId)->exists();
    }

    public function existsByParticipantEntity(Team $team, TeamParticipant $participant): bool
    {
        return $this->existsByParticipantId($team, $participant->getKey());
    }

    public function findBy(Team $team, string|User|TeamParticipant $user): TeamParticipant
    {
        if ($user instanceof User) {
            return $this->findByUserEntity($team, $user);
        }

        if ($user instanceof TeamParticipant) {
            return $this->findByParticipantEntity($team, $user);
        }

        try {
            return $this->findByUserId($team, $user);
        } catch (TeamParticipantNotFound) {
            return $this->findByParticipantId($team, $user);
        }
    }

    public function findByUserId(Team $team, string $userId): TeamParticipant
    {
        return $team->participantList()->where('user_id', $userId)
            ->firstOr(static fn () => throw new TeamParticipantNotFound());
    }

    public function findByUserEntity(Team $team, User $user): TeamParticipant
    {
        return $this->findByUserId($team, $user->getKey());
    }

    public function findByParticipantId(Team $team, string $participantId): TeamParticipant
    {
        return $team->participantList()->whereKey($participantId)
            ->firstOr(static fn () => throw new TeamParticipantNotFound());
    }

    public function findByParticipantEntity(Team $team, TeamParticipant $participant): TeamParticipant
    {
        return $this->findByParticipantId($team, $participant->getKey());
    }

    public function attachUser(Team $team, User $user): TeamParticipant
    {
        $this->existsByUserEntity($team, $user) &&
        throw new TeamParticipantUserAlreadyAttach();

        try {
            $request = [
                'user_id' => $user->getKey(),
                'role' => $team->data->default_role,
            ];

            return DB::transaction(static fn (): TeamParticipant => $team->participant()->create($request));
        } catch (Throwable $e) {
            report($e);
            throw new TeamParticipantNotCreated();
        }
    }

    public function detachUser(Team $team, User $user): void
    {
        ! $this->existsByUserEntity($team, $user) && throw new TeamParticipantNotFound();

        try {
            DB::transaction(static fn () => $team->participant()
                ->where('user_id', $user->getKey())->firstOrFail()->delete());
        } catch (Throwable $e) {
            report($e);
            throw new TeamParticipantNotDetach();
        }
    }
}
