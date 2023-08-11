<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Traits;

trait HandleErrorsUser
{
    private function handleUserIsNew(): void
    {
        $message = __('Oh… This is your first time with me. '.
            'Wait… I will prepare myself to communicate with you. '.
            'It\'s no more than a couple of minutes');

        $this->replyMessage($message);
    }

    private function handleUserIsProcessing(): void
    {
        $this->replyMessage('User is processing');
    }

    private function handleUserSuspended(): void
    {
        $this->replyMessage('User is suspended');
    }

    private function handleUserStopped(): void
    {
        $this->replyMessage('User is stopped');
    }

    private function handleUserHasProblem(): void
    {
        $this->replyMessage('User has problem');
    }

    private function handleUserBlocked(): void
    {
        $this->replyMessage('User is blocked');
    }

    private function handleUserClosed(): void
    {
        $this->replyMessage('User is closed');
    }
}
