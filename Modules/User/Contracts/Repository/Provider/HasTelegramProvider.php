<?php

declare(strict_types=1);

namespace Modules\User\Contracts\Repository\Provider;

use Modules\User\Data\User\Provider\Telegram\CreateUserByTelegramRequest;
use Modules\User\Data\User\Provider\Telegram\CreateUserWithDataByTelegramRequest;
use Modules\User\Entities\User\User;

interface HasTelegramProvider
{
    public function findByTelegram(int $telegramId): User;

    public function createByTelegram(array|CreateUserByTelegramRequest $request): User;

    public function createWithDataByTelegram(array|CreateUserWithDataByTelegramRequest $request): User;
}
