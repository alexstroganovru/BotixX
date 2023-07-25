<?php

declare(strict_types=1);

namespace Modules\User\Data\User;

use App\Enums\LanguageEnum;
use Modules\User\Contracts\Data\CreateUserRequestContract;
use Spatie\LaravelData\Data;

final class CreateUserByTelegramRequest extends Data implements CreateUserRequestContract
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
