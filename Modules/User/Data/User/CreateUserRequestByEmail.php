<?php

declare(strict_types=1);

namespace Modules\User\Data\User;

use Modules\User\Contracts\Data\CreateUserRequestContract;
use Spatie\LaravelData\Data;

final class CreateUserRequestByEmail extends Data implements CreateUserRequestContract
{
    public function __construct(
        public string $email,

        public ?string $name = null,
        public ?string $lastname = null,
    ) {
    }
}
