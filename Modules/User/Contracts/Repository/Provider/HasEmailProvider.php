<?php

declare(strict_types=1);

namespace Modules\User\Contracts\Repository\Provider;

use Modules\User\Data\User\Provider\Email\CreateUserByEmailRequest;
use Modules\User\Data\User\Provider\Email\CreateUserWithDataByEmailRequest;
use Modules\User\Entities\User\User;

interface HasEmailProvider
{
    public function findByEmail(string $email): User;

    public function createByEmail(array|CreateUserByEmailRequest $request): User;

    public function createWithDataByEmail(array|CreateUserWithDataByEmailRequest $request): User;
}
