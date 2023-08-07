<?php

declare(strict_types=1);

namespace Modules\User\Contracts\Repository\Provider;

use Modules\User\Enums\User\UserProviderEnum;

interface UserProviderRepositoryFactoryContract
{
    public function withProvider(UserProviderEnum $provider): self;

    public function make(): UserProviderRepositoryContract;
}
