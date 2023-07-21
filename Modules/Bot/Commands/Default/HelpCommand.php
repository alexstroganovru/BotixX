<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Default;

use InvalidArgumentException;
use Modules\Bot\Commands\AbstractCommand;
use Modules\Bot\Enums\Commands\HelpCommandEnum;
use Telegram\Bot\Actions;
use Telegram\Bot\Keyboard\Keyboard;

class HelpCommand extends AbstractCommand
{
    protected string $name = 'help';

    protected string $description = 'Shows help information\'s';

    protected string $pattern = '{theme}';

    public function handle(): void
    {
        try {
            $command = HelpCommandEnum::fromSlug($this->argument('theme'));
        } catch (InvalidArgumentException) {
            $this->index();
            return;
        }

        match ($command) {
            HelpCommandEnum::INVITING => $this->inviting(),
            default => $this->index(),
        };
    }

    private function index(): void
    {
        $keyboard = [
            'How does the bot invite to the chat?',

        ];

        $reply_markup = Keyboard::inlineButton([
            'text' => 'How does the bot invite to the chat?',
            'url' => '',
            'login_url' => '',
            'callback_data' => '',
            'switch_inline_query' => '',
            'switch_inline_query_current_chat' => '',
            'callback_game' => '',
        ]);

        $this->replyWithMessage([
            'text' => 'You have opened a page for help',
            'reply_markup' => Keyboard::make([
                'keyboard' => [
                    ['Invite'],
                ],
                'resize_keyboard' => true,
                'one_time_keyboard' => true,
            ]),
        ]);
    }

    private function inviting(): string
    {
        $reply_markup = Keyboard::remove();

        $this->replyWithChatAction(['action' => Actions::TYPING]);

        $this->replyWithMessage([
            'text' => 'Help::Inviting',
            'reply_markup' => $reply_markup,
        ]);
    }
}
