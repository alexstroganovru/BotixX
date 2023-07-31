<?php

declare(strict_types=1);

namespace Modules\User\Data\User\Provider\Email;

use App\Data\BaseData;
use App\Enums\LanguageEnum;
use Modules\User\Contracts\Data\User\CreateUserWithDataRequestContract;

final class CreateUserWithDataByEmailRequest extends BaseData implements CreateUserWithDataRequestContract
{
    public function __construct(
        public readonly string $email,
        public readonly ?string $name = null,
        public readonly ?string $middlename = null,
        public readonly ?string $lastname = null,
        public readonly LanguageEnum $language = LanguageEnum::EN,
    ) {
    }
}
