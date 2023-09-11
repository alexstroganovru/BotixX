<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Traits;

use AlexStroganovRu\TelegramBotDialogs\Dialog as TelegramDialog;
use AlexStroganovRu\TelegramBotDialogs\Laravel\Facades\Dialogs;

trait HasDialog
{
    protected string $dialog;

    public function hasDialog(): bool
    {
        return ! empty($this->dialog);
    }

    public function getDialog(): ?string
    {
        return $this->dialog;
    }

    public function setDialog(string $dialog): self
    {
        $this->dialog = $dialog;

        return $this;
    }

    public function runDialog(): void
    {
        $this->typing()->openDialog($this->dialog);
    }

    public function createDialog(string $classname, int $chat_id = null): TelegramDialog
    {
        return new $classname($chat_id ?? $this->getChat()->id, $this->getTelegram());
    }

    public function openDialog(string|TelegramDialog $dialog): void
    {
        is_string($dialog) && $dialog = $this->createDialog($dialog);

        Dialogs::setBot($this->getTelegram())->activate($dialog);
    }
}
