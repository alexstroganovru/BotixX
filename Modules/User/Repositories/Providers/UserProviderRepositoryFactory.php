<?php

declare(strict_types=1);

namespace Modules\User\Repositories\Providers;

use Modules\User\Contracts\Repository\Provider\UserProviderRepositoryContract;
use Modules\User\Contracts\Repository\Provider\UserProviderRepositoryFactoryContract;
use Modules\User\Enums\User\UserProviderEnum;
use Modules\User\Exceptions\UserProviderNotInit;

final class UserProviderRepositoryFactory implements UserProviderRepositoryFactoryContract
{
    private UserProviderEnum $provider;

    public function withProvider(UserProviderEnum $provider): self
    {
        $this->provider = $provider;

        return $this;
    }

    public function make(): UserProviderRepositoryContract
    {
        return match ($this->provider) {
            UserProviderEnum::EMAIL => $this->makeEmailProvider(),
            UserProviderEnum::PHONE => $this->makePhoneProvider(),
            UserProviderEnum::TELEGRAM => $this->makeTelegramProvider(),
            default => throw new UserProviderNotInit(),
        };
    }

    private function makeEmailProvider(): UserEmailProviderRepository
    {
        return app()->make(UserEmailProviderRepository::class);
    }

    private function makePhoneProvider(): UserPhoneProviderRepository
    {
        return app()->make(UserPhoneProviderRepository::class);
    }

    private function makeTelegramProvider(): UserTelegramProviderRepository
    {
        return app()->make(UserTelegramProviderRepository::class);
    }
}
