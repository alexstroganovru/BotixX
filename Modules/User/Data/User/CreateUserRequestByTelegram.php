<?php

declare(strict_types=1);

namespace Modules\User\Data\User;

use Modules\User\Contracts\Data\CreateUserRequestContract;
use Spatie\LaravelData\Data;

final class CreateUserRequestByTelegram extends Data implements CreateUserRequestContract
{
    public function __construct(
        public string $telegram_id,

        public ?string $username = null,

        public ?string $name = null,
        public ?string $lastname = null,
    ) {
    }
}
