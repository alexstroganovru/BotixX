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
use Telegram\Bot\Objects\Chat as TelegramChat;

final class CreateTeamWithDataByTelegramRequest extends BaseData implements CreateTeamWithDataRequestContract
{
    public readonly TeamProviderEnum $provider;

    public function __construct(
        public readonly string $provider_id,
        public readonly ?string $title = null,
        public readonly TeamTypeEnum $type = TeamTypeEnum::P2P,
        public readonly LanguageEnum $language = LanguageEnum::EN,
        public readonly TeamParticipantRoleEnum $default_role = TeamParticipantRoleEnum::USER,
        public readonly ?TeamConfigDataContract $config = null,
    ) {
        $this->provider = TeamProviderEnum::TELEGRAM_BOT;
    }

    public static function fromTelegramChat(TelegramChat $chat, LanguageEnum $language = null): self
    {
        $type = TeamTypeEnum::fromTelegramChatType($chat->type);

        return new self(
            provider_id: (string) $chat->id,
            title: $chat->title ?? $chat->username ? $chat->username :
                implode(' ', array_filter([$chat->firstName, $chat->lastName])),
            type: $type,
            language: $language,
            default_role: $type === TeamTypeEnum::P2P ? TeamParticipantRoleEnum::OWNER : TeamParticipantRoleEnum::USER,
        );
    }
}
