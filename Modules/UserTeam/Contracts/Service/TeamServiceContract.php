<?php

declare(strict_types=1);

namespace Modules\UserTeam\Contracts\Service;

use Modules\UserTeam\Entities\Team\Team;

interface TeamServiceContract
{
    public function get(): Team;

    public function set(Team $team): self;
}
