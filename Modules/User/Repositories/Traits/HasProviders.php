<?php

declare(strict_types=1);

namespace Modules\User\Repositories\Traits;

use Modules\User\Contracts\Data\User\CreateUserRequestContract;
use Modules\User\Contracts\Data\User\CreateUserWithDataRequestContract;
use Modules\User\Contracts\Repository\Provider\UserProviderRepositoryContract;
use Modules\User\Data\User\Provider\Email\CreateUserByEmailRequest;
use Modules\User\Data\User\Provider\Email\CreateUserWithDataByEmailRequest;
use Modules\User\Data\User\Provider\Phone\CreateUserByPhoneRequest;
use Modules\User\Data\User\Provider\Phone\CreateUserWithDataByPhoneRequest;
use Modules\User\Data\User\Provider\Telegram\CreateUserByTelegramRequest;
use Modules\User\Data\User\Provider\Telegram\CreateUserWithDataByTelegramRequest;
use Modules\User\Entities\User\User;
use Modules\User\Enums\User\UserProviderEnum;
use Modules\User\Repositories\Providers\UserProviderManager;

trait HasProviders
{
    public function existsByProvider(string|UserProviderEnum $provider, int|string $id): bool
    {
        return $this->provider($provider)->exists($id);
    }

    public function existsByEmail(string $email): bool
    {
        return $this->existsByProvider(UserProviderEnum::EMAIL, $email);
    }

    public function existsByPhone(string $phone): bool
    {
        return $this->existsByProvider(UserProviderEnum::PHONE, $phone);
    }

    public function existsByTelegram(int $telegramId): bool
    {
        return $this->existsByProvider(UserProviderEnum::TELEGRAM, $telegramId);
    }

    public function findByProvider(string|UserProviderEnum $provider, int|string $value): User
    {
        return $this->provider($provider)->find($value);
    }

    public function findByEmail(string $email): User
    {
        return $this->findByProvider(UserProviderEnum::EMAIL, $email);
    }

    public function findByPhone(string $phone): User
    {
        return $this->findByProvider(UserProviderEnum::PHONE, $phone);
    }

    public function findByTelegram(int $telegramId): User
    {
        return $this->findByProvider(UserProviderEnum::TELEGRAM, $telegramId);
    }

    public function createByProvider(
        string|UserProviderEnum $provider,
        array|CreateUserRequestContract $request,
    ): User {
        return $this->provider($provider)->create($request);
    }

    public function createByTelegram(array|CreateUserByTelegramRequest $request): User
    {
        return $this->createByProvider(UserProviderEnum::TELEGRAM, $request);
    }

    public function createByEmail(array|CreateUserByEmailRequest $request): User
    {
        return $this->createByProvider(UserProviderEnum::EMAIL, $request);
    }

    public function createByPhone(array|CreateUserByPhoneRequest $request): User
    {
        return $this->createByProvider(UserProviderEnum::PHONE, $request);
    }

    public function createWithDataByProvider(
        string|UserProviderEnum $provider,
        array|CreateUserWithDataRequestContract $request,
    ): User {
        return $this->provider($provider)->createWithData($request);
    }

    public function createWithDataByTelegram(array|CreateUserWithDataByTelegramRequest $request): User
    {
        return $this->createWithDataByProvider(UserProviderEnum::TELEGRAM, $request);
    }

    public function createWithDataByEmail(array|CreateUserWithDataByEmailRequest $request): User
    {
        return $this->createWithDataByProvider(UserProviderEnum::EMAIL, $request);
    }

    public function createWithDataByPhone(array|CreateUserWithDataByPhoneRequest $request): User
    {
        return $this->createWithDataByProvider(UserProviderEnum::PHONE, $request);
    }

    public function provider(string|UserProviderEnum $provider): UserProviderRepositoryContract
    {
        is_string($provider) && $provider = UserProviderEnum::fromSlug($provider);

        return UserProviderManager::provider($provider);
    }
}
