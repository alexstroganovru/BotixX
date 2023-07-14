<?php

declare(strict_types=1);

namespace Modules\UserTeam\Repositories;

use App\Repositories\BaseRepository;
use Modules\UserTeam\Contracts\Repository\TeamParticipantRepositoryContract;
use Modules\UserTeam\Contracts\Repository\TeamRepositoryContract;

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
}
