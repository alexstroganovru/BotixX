<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service;

use Modules\Bot\Contracts\Data\Job\Bot\Messaging\CopyMessageRequestContract;
use Modules\Bot\Contracts\Data\Job\Bot\Messaging\DeleteMessageRequestContract;
use Modules\Bot\Contracts\Data\Job\Bot\Messaging\ForwardMessageRequestContract;
use Modules\Bot\Contracts\Data\Job\Bot\Messaging\ReplyMessageRequestContract;
use Modules\Bot\Contracts\Data\Job\Bot\Messaging\SendMessageRequestContract;
use Telegram\Bot\Objects\Message as TelegramMessage;

interface BotActionsContract
{
    public function sendMessage(SendMessageRequestContract $request): TelegramMessage;

    public function replyMessage(ReplyMessageRequestContract $request): TelegramMessage;

    public function forwardMessage(ForwardMessageRequestContract $request): TelegramMessage;

    public function copyMessage(CopyMessageRequestContract $request): TelegramMessage;

    public function deleteMessage(DeleteMessageRequestContract $request): bool;

    public function getMenuCommands(): array;
}
