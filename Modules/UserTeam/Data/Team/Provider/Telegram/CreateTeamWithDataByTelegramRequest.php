<?php

declare(strict_types=1);

namespace Modules\UserTeam\Data\Team\Provider\Telegram;

use App\Data\BaseData;
use App\Enums\LanguageEnum;
use Modules\UserTeam\Contracts\Data\Team\CreateTeamWithDataRequestContract;
use Modules\UserTeam\Contracts\Data\Team\TeamConfigDataContract;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantRoleEnum;
use Modules\UserTeam\Enums\Team\TeamProviderEnum;
use Modules\UserTeam\Enums\Team\TeamTypeEnum;

final class CreateTeamWithDataByTelegramRequest extends BaseData implements CreateTeamWithDataRequestContract
{
    public readonly TeamProviderEnum $provider;

    public readonly TeamParticipantRoleEnum $default_role;

    public function __construct(
        public readonly string $provider_id,
        public readonly ?string $title = null,
        public readonly TeamTypeEnum $type = TeamTypeEnum::P2P,
        public readonly LanguageEnum $language = LanguageEnum::EN,
        public readonly ?TeamConfigDataContract $config = null,
    ) {
        $this->provider = TeamProviderEnum::TELEGRAM_BOT;
        $this->default_role = TeamParticipantRoleEnum::USER;
    }
}
