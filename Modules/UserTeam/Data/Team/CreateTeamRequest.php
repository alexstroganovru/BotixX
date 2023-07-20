<?php

declare(strict_types=1);

namespace Modules\UserTeam\Data\Team;

use Modules\UserTeam\Contracts\Data\CreateTeamRequestContract;
use Modules\UserTeam\Enums\TeamProviderEnum;
use Modules\UserTeam\Enums\TeamRoleEnum;
use Modules\UserTeam\Enums\TeamTypeEnum;
use Spatie\LaravelData\Data;

class CreateTeamRequest extends Data implements CreateTeamRequestContract
{
    public function __construct(
        public readonly TeamProviderEnum $provider,

        public readonly ?string $provider_id = null,

        public readonly TeamTypeEnum $type = TeamTypeEnum::P2P,

        public readonly ?string $title = null,

        public readonly TeamRoleEnum $default_role = TeamRoleEnum::GUEST,
    ) {
    }
}
