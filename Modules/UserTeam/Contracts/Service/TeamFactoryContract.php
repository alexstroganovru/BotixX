<?php

declare(strict_types=1);

namespace Modules\UserTeam\Contracts\Service;

use Modules\UserTeam\Entities\Team\Team;

interface TeamFactoryContract
{
    public function withModel(Team $team): self;

    public function make(): TeamServiceContract;
}
