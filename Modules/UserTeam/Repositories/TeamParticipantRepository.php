<?php

declare(strict_types=1);

namespace Modules\UserTeam\Repositories;

use App\Repositories\BaseRepository;
use Modules\UserTeam\Contracts\Repository\TeamParticipantRepositoryContract;

final readonly class TeamParticipantRepository extends BaseRepository implements TeamParticipantRepositoryContract
{
}
