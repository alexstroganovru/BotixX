<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Traits;

trait HandleErrorsUser
{
    private function handleUserIsNew(): void
    {
        $message = __('Wow… This is your first time with me. '.
            'Wait… I will prepare myself to communicate with you. '.
            'It\'s no more than a couple of minutes');

        $this->replyMessage($message);
    }

    private function handleUserIsProcessing(): void
    {
        $this->replyMessage(__('I\'m still in the process... There is very little left'));
    }

    private function handleUserSuspended(): void
    {
        $this->replyMessage(__('You have been temporarily suspended access to me'));
    }

    private function handleUserStopped(): void
    {
        $this->replyMessage(__('Access to me has been stopped for you'));
    }

    private function handleUserHasProblem(): void
    {
        $this->replyMessage(__('During the work, an error occurred... Temporarily, access is suspended. I will fix everything as soon as possible and give you access again :)'));
    }

    private function handleUserBlocked(): void
    {
        $this->replyMessage(__('Your account has been completely blocked from accessing me'));
    }

    private function handleUserClosed(): void
    {
        $this->replyMessage(__('User is closed'));
    }
}
