<?php

declare(strict_types=1);

namespace Modules\UserTeam\Contracts\Data\Team;

interface CreateTeamWithDataRequestContract
{
    public function toArray(): array;
}
