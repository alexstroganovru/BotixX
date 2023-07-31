<?php

declare(strict_types=1);

namespace Modules\User\Data\User\Provider\Phone;

use App\Data\BaseData;
use Modules\User\Contracts\Data\User\CreateUserRequestContract;

final class CreateUserByPhoneRequest extends BaseData implements CreateUserRequestContract
{
    public function __construct(
        public readonly string $phone,
    ) {
    }
}
