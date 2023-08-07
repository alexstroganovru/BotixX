<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Repository\Trait;

use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Enums\Bot\BotStatusEnum;

interface HasStatus
{
    public function changeStatus(Bot $bot, BotStatusEnum $status = BotStatusEnum::NEW): void;

    public function changeStatusToNew(Bot $bot): void;

    public function changeStatusToQueue(Bot $bot): void;

    public function changeStatusToProcessing(Bot $bot): void;

    public function changeStatusToActive(Bot $bot): void;

    public function changeStatusToPaused(Bot $bot): void;

    public function changeStatusToStopped(Bot $bot): void;

    public function changeStatusToFailed(Bot $bot): void;

    public function changeStatusToBlocked(Bot $bot): void;

    public function changeStatusToClosed(Bot $bot): void;
}
