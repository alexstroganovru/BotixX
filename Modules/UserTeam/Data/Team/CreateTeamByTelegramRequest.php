<?php

declare(strict_types=1);

namespace Modules\UserTeam\Data\Team;

use App\Enums\LanguageEnum;
use Modules\UserTeam\Contracts\Data\CreateTeamRequestContract;
use Modules\UserTeam\Enums\TeamProviderEnum;
use Modules\UserTeam\Enums\TeamTypeEnum;
use Spatie\LaravelData\Data;

final class CreateTeamByTelegramRequest extends Data implements CreateTeamRequestContract
{
    public readonly TeamProviderEnum $provider;

    public function __construct(
        public readonly string $provider_id,

        public readonly TeamTypeEnum $type = TeamTypeEnum::P2P,

        public readonly ?string $title = null,

        public readonly LanguageEnum $language = LanguageEnum::EN,
    ) {
        $this->provider = TeamProviderEnum::BOT;
    }
}
