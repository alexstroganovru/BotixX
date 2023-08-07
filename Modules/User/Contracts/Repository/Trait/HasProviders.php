<?php

declare(strict_types=1);

namespace Modules\User\Contracts\Repository\Trait;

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

interface HasProviders
{
    public function existsByProvider(string|UserProviderEnum $provider, int|string $id): bool;

    public function existsByEmail(string $email): bool;

    public function existsByPhone(string $phone): bool;

    public function existsByTelegram(int $telegramId): bool;

    public function findByProvider(string|UserProviderEnum $provider, int|string $value): User;

    public function findByEmail(string $email): User;

    public function findByPhone(string $phone): User;

    public function findByTelegram(int $telegramId): User;

    public function createByProvider(
        string|UserProviderEnum $provider,
        array|CreateUserRequestContract $request,
    ): User;

    public function createByTelegram(array|CreateUserByTelegramRequest $request): User;

    public function createByEmail(array|CreateUserByEmailRequest $request): User;

    public function createByPhone(array|CreateUserByPhoneRequest $request): User;

    public function createWithDataByProvider(
        string|UserProviderEnum $provider,
        array|CreateUserWithDataRequestContract $request,
    ): User;

    public function createWithDataByTelegram(array|CreateUserWithDataByTelegramRequest $request): User;

    public function createWithDataByEmail(array|CreateUserWithDataByEmailRequest $request): User;

    public function createWithDataByPhone(array|CreateUserWithDataByPhoneRequest $request): User;

    public function provider(string|UserProviderEnum $provider): UserProviderRepositoryContract;
}
