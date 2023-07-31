<?php

declare(strict_types=1);

namespace Modules\UserTeam\Contracts\Repository\Provider;

use Modules\UserTeam\Data\Team\Provider\Telegram\CreateTeamByTelegramRequest;
use Modules\UserTeam\Data\Team\Provider\Telegram\CreateTeamWithDataByTelegramRequest;
use Modules\UserTeam\Entities\Team\Team;

interface HasTelegramProvider
{
    public function findByTelegram(int $telegramId): Team;

    public function createByTelegram(array|CreateTeamByTelegramRequest $request): Team;

    public function createWithDataByTelegram(array|CreateTeamWithDataByTelegramRequest $request): Team;
}
