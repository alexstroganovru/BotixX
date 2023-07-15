<?php

declare(strict_types=1);

namespace Modules\UserTeam\Data\Team;

use Modules\UserTeam\Contracts\Data\CreateTeamRequestContract;
use Modules\UserTeam\Enums\TeamProviderEnum;
use Modules\UserTeam\Enums\TeamTypeEnum;
use Spatie\LaravelData\Data;

final class CreateTeamRequestByTelegram extends Data implements CreateTeamRequestContract
{
    public function __construct(
        public string $provider_id,

        public TeamProviderEnum $provider = TeamProviderEnum::TELEGRAM_BOT,

        public TeamTypeEnum $type = TeamTypeEnum::P2P,

        public ?string $title = null,
    ) {
    }
}
