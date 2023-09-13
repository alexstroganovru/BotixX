<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Base;

use Modules\Bot\Commands\AbstractCommand;
use Modules\Bot\Jobs\Messaging\SendMessageToBot;
use Modules\Bot\Messages\Base\DevMessage;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\SendMessageRequest;

class DevCommand extends AbstractCommand
{
    protected string $name = 'dev';

    protected array $aliases = ['developer', 'developers'];

    protected string $description = 'Shows information about the developer';

    protected bool $removeReplyMessage = true;

    public function run(): void
    {
        $this->typing()->sendMessage(new DevMessage());

        $this->notyToAdmin();
    }

    private function notyToAdmin(): void
    {
        SendMessageToBot::dispatch(
            $this->botService->getBot(),
            SendMessageRequest::from([
                'chat_id' => config('telegram.admin'),
                'text' => __('bot.developer.noty', [
                    'username' => $this->getAuthor()->username,
                ]),
            ])
        );
    }
}
