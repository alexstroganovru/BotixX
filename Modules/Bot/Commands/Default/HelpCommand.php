<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Default;

use Modules\Bot\Commands\AbstractCommand;
use Modules\Bot\Enums\Commands\HelpCommandEnum;
use Telegram\Bot\Actions;
use Telegram\Bot\Keyboard\Keyboard;
use Throwable;

class HelpCommand extends AbstractCommand
{
    protected string $name = 'help';

    protected string $description = 'Shows help information\'s';

    protected string $pattern = '{theme}';

    public function handle(): void
    {
        try {
            $command = HelpCommandEnum::fromSlug($this->argument('theme'));
        } catch (Throwable) {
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
        $this->replyWithMessage([
            'text' => 'You have opened a page for help',
            'reply_markup' => Keyboard::make([
                'keyboard' => [
                    Keyboard::inlineButton([
                        'text' => 'How does the bot invite to the chat?',
                        'url' => '/help inviting',
                    ]),
                ],
                'resize_keyboard' => true,
                'one_time_keyboard' => true,
            ]),
        ]);
    }

    private function inviting(): string
    {
        $this->replyWithChatAction(['action' => Actions::TYPING]);

        $this->replyWithMessage([
            'text' => 'Help::Inviting',
            'reply_markup' => Keyboard::remove(),
        ]);
    }
}
