<?php

declare(strict_types=1);

namespace Modules\Bot\CallbackCommands;

use AlexStroganovRu\TelegramBotCallbackCommands\CallbackCommand;
use Modules\Bot\Actions\Traits;
use Modules\Bot\Contracts\Command\CallbackCommandContract;
use Telegram\Bot\Objects\User as TelegramAuthor;

abstract class AbstractCallbackCommand extends CallbackCommand implements CallbackCommandContract
{
    use Traits\Command;

    protected string $callbackText = 'bot.command.callback';

    public function getCallbackText(): string
    {
        return __($this->callbackText);
    }

    protected function getAuthor(): TelegramAuthor
    {
        return $this->getUpdate()->callbackQuery->from;
    }
}
