<?php

declare(strict_types=1);

namespace Modules\UserTeam\Contracts\Data\Team;

interface AddTeamLogRequestContract
{
    public function toArray(): array;
}
