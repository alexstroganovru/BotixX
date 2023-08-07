<?php

declare(strict_types=1);

namespace Modules\UserTeam\Repositories\Providers;

use Modules\UserTeam\Contracts\Data\Team\CreateTeamRequestContract;
use Modules\UserTeam\Contracts\Data\Team\CreateTeamWithDataRequestContract;
use Modules\UserTeam\Data\Team\Provider\Telegram\CreateTeamByTelegramRequest;
use Modules\UserTeam\Data\Team\Provider\Telegram\CreateTeamWithDataByTelegramRequest;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\TeamProviderEnum;

final class TeamTelegramProviderRepository extends AbstractRepositoryProvider
{
    public TeamProviderEnum $provider = TeamProviderEnum::TELEGRAM_BOT;

    public function create(array|CreateTeamRequestContract|CreateTeamByTelegramRequest $request): Team
    {
        is_array($request) && $request = CreateTeamByTelegramRequest::from($request);

        return parent::create($request);
    }

    public function createWithData(
        array|CreateTeamWithDataRequestContract|CreateTeamWithDataByTelegramRequest $request,
    ): Team {
        is_array($request) && $request = CreateTeamWithDataByTelegramRequest::from($request);

        return parent::createWithData($request);
    }
}
