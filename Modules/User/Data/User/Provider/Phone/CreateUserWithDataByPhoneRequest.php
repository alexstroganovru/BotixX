<?php

declare(strict_types=1);

namespace Modules\User\Data\User\Provider\Phone;

use App\Data\BaseData;
use App\Enums\LanguageEnum;
use Modules\User\Contracts\Data\User\CreateUserWithDataRequestContract;

final class CreateUserWithDataByPhoneRequest extends BaseData implements CreateUserWithDataRequestContract
{
    public function __construct(
        public readonly string $phone,
        public readonly LanguageEnum $language = LanguageEnum::EN,
    ) {
    }
}
