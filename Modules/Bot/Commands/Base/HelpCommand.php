<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Base;

use Modules\ArtBot\Commands\AbstractArtBotCommand;
use Modules\Bot\Enums\Commands\HelpCommandEnum;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\Reply\ReplyMessageRequest;
use Throwable;

class HelpCommand extends AbstractArtBotCommand
{
    protected string $name = 'help';

    protected string $description = 'Shows help information\'s';

    protected string $pattern = '{theme}';

    public function run(): void
    {
        try {
            $command = HelpCommandEnum::fromSlug($this->argument('theme'));
        } catch (Throwable) {
            $this->replyMessage(ReplyMessageRequest::from(['text' => 'Help::NotFound']));
            $this->index();
            return;
        }

        $this->factory($command);
    }

    private function factory(HelpCommandEnum $command): void
    {
        match ($command) {
            HelpCommandEnum::INVITING => $this->inviting(),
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
