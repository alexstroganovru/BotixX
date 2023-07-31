<?php

declare(strict_types=1);

namespace Modules\User\Data\User\Provider\Telegram;

use App\Data\BaseData;
use App\Enums\LanguageEnum;
use Modules\User\Contracts\Data\User\CreateUserWithDataRequestContract;

final class CreateUserWithDataByTelegramRequest extends BaseData implements CreateUserWithDataRequestContract
{
    public function __construct(
        public readonly string $telegram_id,
        public readonly ?string $username = null,
        public readonly ?string $name = null,
        public readonly ?string $lastname = null,
        public readonly LanguageEnum $language = LanguageEnum::EN,
    ) {
    }
}
