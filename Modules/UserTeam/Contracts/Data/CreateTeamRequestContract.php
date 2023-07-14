<?php

declare(strict_types=1);

namespace Modules\UserTeam\Contracts\Data;

interface CreateTeamRequestContract
{
    public function toArray(): array;
}
