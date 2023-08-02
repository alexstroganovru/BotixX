<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Repository;

use Modules\Bot\Entities\Bot\Bot;
use Modules\User\Entities\User\User;

interface BotParticipantRepositoryContract
{
    public function exists(Bot $bot, User $user): bool;

    public function attach(Bot $bot, User $user): void;
}
