<?php

declare(strict_types=1);

namespace Modules\User\Repositories\Providers;

use Modules\User\Contracts\Data\User\CreateUserRequestContract;
use Modules\User\Contracts\Data\User\CreateUserWithDataRequestContract;
use Modules\User\Data\User\Provider\Telegram\CreateUserByTelegramRequest;
use Modules\User\Data\User\Provider\Telegram\CreateUserWithDataByTelegramRequest;
use Modules\User\Entities\User\User;
use Modules\User\Exceptions\Model\User\UserNotFound;

final class UserTelegramProviderRepository extends AbstractRepositoryProvider
{
    public function exists(int|string $telegramId): bool
    {
        return User::query()->where('telegram_id', $telegramId)->exists();
    }

    public function find(int|string $telegramId): User
    {
        return User::query()->where('telegram_id', $telegramId)
            ->firstOr(static fn () => throw new UserNotFound());
    }

    public function create(array|CreateUserRequestContract|CreateUserByTelegramRequest $request): User
    {
        is_array($request) && $request = CreateUserByTelegramRequest::from($request);

        return parent::create($request);
    }

    public function createWithData(array|CreateUserWithDataRequestContract $request): User
    {
        is_array($request) && $request = CreateUserWithDataByTelegramRequest::from($request);

        return parent::createWithData($request);
    }
}
