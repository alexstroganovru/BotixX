<?php

declare(strict_types=1);

namespace Modules\User\Repositories\Traits\Provider;

use Modules\User\Data\User\Provider\Telegram\CreateUserByTelegramRequest;
use Modules\User\Data\User\Provider\Telegram\CreateUserWithDataByTelegramRequest;
use Modules\User\Entities\User\User;
use Modules\User\Exceptions\Model\User\UserNotFound;

trait ProviderTelegram
{
    public function findByTelegram(int $telegramId): User
    {
        return User::query()->where('telegram_id', $telegramId)
            ->firstOr(static fn () => throw new UserNotFound());
    }

    public function createByTelegram(array|CreateUserByTelegramRequest $request): User
    {
        is_array($request) && $request = CreateUserByTelegramRequest::from($request);

        return $this->create($request);
    }

    public function createWithDataByTelegram(array|CreateUserWithDataByTelegramRequest $request): User
    {
        is_array($request) && $request = CreateUserWithDataByTelegramRequest::from($request);

        return $this->createWithData($request);
    }
}
