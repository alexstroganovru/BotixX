<?php

declare(strict_types=1);

namespace Modules\Bot\Repositories\Traits;

use DB;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Enums\Bot\BotStatusEnum;
use Modules\Bot\Exceptions\Model\Bot\BotNotChangeStatus;
use Throwable;

trait HasStatus
{
    public function changeStatus(Bot $bot, BotStatusEnum $status = BotStatusEnum::NEW): void
    {
        try {
            DB::transaction(static fn () => $bot->update(['status' => $status]));
        } catch (Throwable $e) {
            report($e);
            throw new BotNotChangeStatus();
        }
    }

    public function changeStatusToNew(Bot $bot): void
    {
        $this->changeStatus($bot);
    }

    public function changeStatusToQueue(Bot $bot): void
    {
        $this->changeStatus($bot, status: BotStatusEnum::QUEUE);
    }

    public function changeStatusToProcessing(Bot $bot): void
    {
        $this->changeStatus($bot, status: BotStatusEnum::PROCESSING);
    }

    public function changeStatusToActive(Bot $bot): void
    {
        $this->changeStatus($bot, status: BotStatusEnum::ACTIVE);
    }

    public function changeStatusToPaused(Bot $bot): void
    {
        $this->changeStatus($bot, status: BotStatusEnum::PAUSED);
    }

    public function changeStatusToStopped(Bot $bot): void
    {
        $this->changeStatus($bot, status: BotStatusEnum::STOPPED);
    }

    public function changeStatusToFailed(Bot $bot): void
    {
        $this->changeStatus($bot, status: BotStatusEnum::FAILED);
    }

    public function changeStatusToBlocked(Bot $bot): void
    {
        $this->changeStatus($bot, status: BotStatusEnum::BLOCKED);
    }

    public function changeStatusToClosed(Bot $bot): void
    {
        $this->changeStatus($bot, status: BotStatusEnum::CLOSED);
    }
}
