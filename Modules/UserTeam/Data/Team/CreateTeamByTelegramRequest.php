<?php

declare(strict_types=1);

namespace Modules\UserTeam\Data\Team;

use Modules\UserTeam\Contracts\Data\CreateTeamRequestContract;
use Modules\UserTeam\Enums\TeamProviderEnum;
use Modules\UserTeam\Enums\TeamTypeEnum;
use Spatie\LaravelData\Data;

final class CreateTeamByTelegramRequest extends Data implements CreateTeamRequestContract
{
    public readonly TeamProviderEnum $provider;

    public function __construct(
        public string $provider_id,

        public TeamTypeEnum $type = TeamTypeEnum::P2P,

        public ?string $title = null,
    ) {
        $this->provider = TeamProviderEnum::BOT;
    }
}
