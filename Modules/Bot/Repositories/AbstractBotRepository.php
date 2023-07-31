<?php

declare(strict_types=1);

namespace Modules\Bot\Repositories;

use App\Repositories\BaseRepository;
use Modules\Bot\Contracts\Repository\BaseBotRepositoryContract;
use Modules\User\Contracts\Repository\UserRepositoryContract;
use Modules\UserTeam\Contracts\Repository\TeamRepositoryContract;

abstract readonly class AbstractBotRepository extends BaseRepository implements BaseBotRepositoryContract
{
    public function __construct(
        public UserRepositoryContract $user,
        public TeamRepositoryContract $team,
    ) {
    }

    public function auth(): void
    {
    }
}
