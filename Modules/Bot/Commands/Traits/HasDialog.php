<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Traits;

use Modules\Bot\Contracts\Dialog\DialogContract;
use Modules\Bot\Jobs\Dialoging\OpenDialogToBot;
use Modules\Services\ExtServices\Messages\Telegram\Data\Dialog\OpenDialogRequest;

trait HasDialog
{
    /** @param  class-string<DialogContract>  $dialog */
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

    public function openDialog(string $dialog): void
    {
        OpenDialogToBot::dispatch(
            $this->botService->getBot(),
            OpenDialogRequest::from(['chat_id' => $this->getChat()->id, 'dialog' => $dialog])
        );
    }
}
