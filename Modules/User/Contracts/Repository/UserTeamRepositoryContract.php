<?php

declare(strict_types=1);

namespace Modules\User\Contracts\Repository;

use Illuminate\Support\Collection;
use Modules\User\Entities\User\User;

interface UserTeamRepositoryContract
{
    public function getAvailableForManagement(User $user): Collection;
}
