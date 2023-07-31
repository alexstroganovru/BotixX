<?php

declare(strict_types=1);

namespace Modules\UserTeam\Contracts\Data\Team;

interface CreateTeamDataRequestContract
{
    public function toArray(): array;
}
