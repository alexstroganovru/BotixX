<?php

declare(strict_types=1);

namespace Modules\User\Data\User;

use App\Data\BaseData;
use App\Enums\LanguageEnum;
use Modules\User\Contracts\Data\User\CreateUserDataRequestContract;

final class CreateUserDataRequest extends BaseData implements CreateUserDataRequestContract
{
    public function __construct(
        public ?string $username = null,
        public ?string $name = null,
        public ?string $middlename = null,
        public ?string $lastname = null,
        public LanguageEnum $language = LanguageEnum::EN,
    ) {
    }
}
