<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Base;

use Exception;
use Modules\Bot\Commands\AbstractCommand;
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
        $this->replyMessage(__('You have opened a page for help information\'s'));
    }

    private function inviting(): void
    {
        $this->typing()->replyMessage(__('Help::Inviting bot'));
    }
}
