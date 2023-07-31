<?php

declare(strict_types=1);

namespace Modules\User\Data\User;

use App\Data\BaseData;
use App\Enums\LanguageEnum;
use Modules\User\Contracts\Data\User\CreateUserWithDataRequestContract;

final class CreateUserWithDataRequest extends BaseData implements CreateUserWithDataRequestContract
{
    public function __construct(
        public ?string $telegram_id = null,
        public ?string $phone = null,
        public ?string $email = null,
        public ?string $password = null,
        public ?string $username = null,
        public ?string $name = null,
        public ?string $middlename = null,
        public ?string $lastname = null,
        public LanguageEnum $language = LanguageEnum::EN,
    ) {
    }
}
