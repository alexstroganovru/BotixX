<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Base;

use Modules\Bot\Commands\AbstractCommand;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\DeleteMessageRequest;
use Telegram\Bot\Objects\Message as TelegramMessage;
use Telegram\Bot\Objects\User as TelegramUser;

class StartCommand extends AbstractCommand
{
    protected string $name = 'start';

    protected array $aliases = ['restart', 'init'];

    protected string $description = 'Start/restart of the bot';

    public function run(): void
    {
        $this->typing();

        /** @var TelegramMessage $message */
        $message = $this->getUpdate()->getMessage();

        /** @var TelegramUser $user */
        $user = $message->from;

        $this->deleteMessage(DeleteMessageRequest::from([
            'chat_id' => $message->chat->id,
            'message_id' => $message->messageId,
        ]));

        $this->replyMessage("Hello {$user->username}! You initialed this bot");
    }
}
