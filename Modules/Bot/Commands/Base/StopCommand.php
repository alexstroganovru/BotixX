<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Base;

use Modules\Bot\Commands\AbstractCommand;
use Modules\Bot\Exceptions\Command\Stop\ChatAutoServiceOnNotFound;
use Modules\Bot\Exceptions\Command\Stop\ChatDialogOnNotFound;
use Modules\Bot\Messages\Base\Stop\StopAutoServiceMessage;
use Modules\Bot\Messages\Base\Stop\StopDialogMessage;

class StopCommand extends AbstractCommand
{
    protected string $name = 'stop';

    protected string $description = 'Stop dialog or auto-service';

    protected bool $removeReplyMessage = true;

    public function run(): void
    {
        $this->stopDialog();

        $this->stopAutoService();
    }

    private function stopDialog(): void
    {
        try {
            $this->botService->commandHandler()->chats()
                ->closeChatDialogs($this->team);

            $this->sendMessage(new StopDialogMessage());
        } catch (ChatDialogOnNotFound) {
            // It's ok if dialog not found. No send message to user.
        }
    }

    private function stopAutoService(): void
    {
        try {
            $this->botService->commandHandler()->chats()
                ->disablingChatAutoService($this->team);

            $this->sendMessage(new StopAutoServiceMessage());
        } catch (ChatAutoServiceOnNotFound) {
            // It's ok if auto-service not found. No send message to user.
        }
    }
}
