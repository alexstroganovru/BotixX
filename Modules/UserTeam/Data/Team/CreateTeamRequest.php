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
        public TeamProviderEnum $provider,
        public ?string $provider_id = null,

        public TeamTypeEnum $type = TeamTypeEnum::P2P,

        public ?string $title = null,

        public TeamRoleEnum $default_role = TeamRoleEnum::GUEST,
    ) {
    }
}
