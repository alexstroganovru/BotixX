<?php

declare(strict_types=1);

namespace Modules\UserTeam\Repositories\Traits\Provider;

use Modules\UserTeam\Data\Team\Provider\Telegram\CreateTeamByTelegramRequest;
use Modules\UserTeam\Data\Team\Provider\Telegram\CreateTeamWithDataByTelegramRequest;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\TeamProviderEnum;

trait ProviderTelegram
{
    public function findByTelegram(int $telegramId): Team
    {
        return $this->findByProviderId($telegramId, provider: TeamProviderEnum::TELEGRAM_BOT);
    }

    public function createByTelegram(array|CreateTeamByTelegramRequest $request): Team
    {
        is_array($request) && $request = CreateTeamByTelegramRequest::from($request);

        return $this->create($request);
    }

    public function createWithDataByTelegram(array|CreateTeamWithDataByTelegramRequest $request): Team
    {
        is_array($request) && $request = CreateTeamWithDataByTelegramRequest::from($request);

        return $this->createWithData($request);
    }
}
