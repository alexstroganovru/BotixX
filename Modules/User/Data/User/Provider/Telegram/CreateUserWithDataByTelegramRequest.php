<?php

declare(strict_types=1);

namespace Modules\User\Data\User\Provider\Telegram;

use App\Data\BaseData;
use App\Enums\LanguageEnum;
use Modules\User\Contracts\Data\User\CreateUserWithDataRequestContract;
use Telegram\Bot\Objects\User as TelegramUser;

final class CreateUserWithDataByTelegramRequest extends BaseData implements CreateUserWithDataRequestContract
{
    public function __construct(
        public readonly int $telegram_id,
        public readonly ?string $username = null,
        public readonly ?string $name = null,
        public readonly ?string $lastname = null,
        public readonly LanguageEnum $language = LanguageEnum::EN,
    ) {
    }

    public static function fromTelegramUser(TelegramUser $user): self
    {
        return new self(
            telegram_id: $user->id,
            username: $user->username,
            name: $user->first_name,
            lastname: $user->last_name,
            language: LanguageEnum::fromSlug($user->language_code),
        );
    }
}
