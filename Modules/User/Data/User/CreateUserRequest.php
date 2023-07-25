<?php

declare(strict_types=1);

namespace Modules\User\Data\User;

use App\Enums\LanguageEnum;
use Modules\User\Contracts\Data\CreateUserRequestContract;
use Spatie\LaravelData\Data;

final class CreateUserRequest extends Data implements CreateUserRequestContract
{
    public function __construct(
        public ?string $telegram_id = null,

        public ?string $phone = null,
        public ?string $email = null,

        public ?string $username = null,

        public ?string $name = null,
        public ?string $middlename = null,
        public ?string $lastname = null,

        public LanguageEnum $language = LanguageEnum::EN,
    ) {
    }
}
