<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Base;

use Exception;
use Modules\Bot\Commands\AbstractCommand;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\Reply\ReplyMessageRequest;
use Throwable;

class HelpCommand extends AbstractCommand
{
    protected string $name = 'help';

    protected string $description = 'Shows help information\'s';

    protected string $pattern = '{theme}';

    public function run(): void
    {
        try {
            $theme = $this->argument('theme');

            ! $theme && throw new Exception();
        } catch (Throwable) {
            $this->index();
            return;
        }

        $this->factory($theme);
    }

    private function factory(string $command): void
    {
        match ($command) {
            'inviting' => $this->inviting(),
            default => $this->index(),
        };
    }

    private function index(): void
    {
        $this->replyMessage(ReplyMessageRequest::from(['text' => 'You have opened a page for help']));
    }

    private function inviting(): void
    {
        $this->typing()->replyMessage(ReplyMessageRequest::from(['text' => 'Help::Inviting']));
    }
}
