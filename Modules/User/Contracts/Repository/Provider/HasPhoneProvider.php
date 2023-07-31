<?php

declare(strict_types=1);

namespace Modules\User\Contracts\Repository\Provider;

use Modules\User\Data\User\Provider\Phone\CreateUserByPhoneRequest;
use Modules\User\Data\User\Provider\Phone\CreateUserWithDataByPhoneRequest;
use Modules\User\Entities\User\User;

interface HasPhoneProvider
{
    public function findByPhone(string $phone): User;

    public function createByPhone(array|CreateUserByPhoneRequest $request): User;

    public function createWithDataByPhone(array|CreateUserWithDataByPhoneRequest $request): User;
}
