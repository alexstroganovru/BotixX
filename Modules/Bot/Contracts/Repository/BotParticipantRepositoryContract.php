<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Repository;

use Modules\Bot\Entities\Bot\Bot;
use Modules\User\Entities\User\User;

interface BotParticipantRepositoryContract
{
    public function existsBy(Bot $bot, string|User $user): bool;

    public function existsById(Bot $bot, string $userId): bool;

    public function existsByEntity(Bot $bot, User $user): bool;

    public function attach(Bot $bot, User $user): void;
}
