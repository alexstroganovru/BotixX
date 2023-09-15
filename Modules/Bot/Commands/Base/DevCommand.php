<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Base;

use Modules\Bot\Commands\AbstractCommand;
use Modules\Bot\Messages\Base\DevMessage;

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
        $this->sendMessageToChat(
            config('telegram.admin'),
            (new DevMessage(text: 'bot.developer.noty'))
                ->setReplace(['username' => $this->getAuthor()->username])
        );
    }
}
