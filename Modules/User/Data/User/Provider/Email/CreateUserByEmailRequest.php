<?php

declare(strict_types=1);

namespace Modules\User\Data\User\Provider\Email;

use App\Data\BaseData;
use Modules\User\Contracts\Data\User\CreateUserRequestContract;

final class CreateUserByEmailRequest extends BaseData implements CreateUserRequestContract
{
    public function __construct(
        public readonly string $email,
    ) {
    }
}
