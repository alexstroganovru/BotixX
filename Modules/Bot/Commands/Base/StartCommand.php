<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Base;

use Modules\Bot\Commands\AbstractCommand;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\Reply\ReplyMessageRequest;
use Telegram\Bot\Keyboard\Keyboard as TelegramKeyboard;
use Telegram\Bot\Objects\User as TelegramUser;

class StartCommand extends AbstractCommand
{
    protected string $name = 'start';

    protected array $aliases = ['restart', 'init'];

    protected string $description = 'Start/restart of the bot';

    protected bool $removeReplyMessage = true;

    public function run(): void
    {
        $this->typing();

        /** @var TelegramUser $user */
        $user = $this->getUpdate()->getMessage()->from;

        $this->replyMessage(__('Hello :username! You initialed this bot', ['username' => $user->username]));

        $this->replyMessage(ReplyMessageRequest::from([
            'text' => 'Menu',
            'message_thread_id' => $message->message_thread_id ?? null,
            'reply_markup' => $this->inlineKeyboard([
                [
                    TelegramKeyboard::button(['text' => __('-- [ S - T - A - R - T ] --'), 'callback_data' => '!/chats']),
                ],
            ]),
        ]));

        /*
        $keyboard = TelegramKeyboard::make()->inline()->row([
            TelegramKeyboard::button(['text' => __('-- [ S - T - A - R - T ] --'), 'callback_data' => '!/chats']),
        ]);
        $this->replyWithMessage(['text' => 'Menu', 'reply_markup' => $keyboard]);
        */
    }
}
