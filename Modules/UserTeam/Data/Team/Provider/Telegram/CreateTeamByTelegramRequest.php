<?php

declare(strict_types=1);

namespace Modules\UserTeam\Data\Team\Provider\Telegram;

use App\Data\BaseData;
use Modules\UserTeam\Contracts\Data\Team\CreateTeamRequestContract;
use Modules\UserTeam\Enums\Team\TeamProviderEnum;

final class CreateTeamByTelegramRequest extends BaseData implements CreateTeamRequestContract
{
    public readonly TeamProviderEnum $provider;

    public function __construct(
        public readonly string $provider_id,
    ) {
        $this->provider = TeamProviderEnum::TELEGRAM_BOT;
    }
}
