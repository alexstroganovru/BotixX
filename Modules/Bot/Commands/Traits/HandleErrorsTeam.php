<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Traits;

trait HandleErrorsTeam
{
    public function handleTeamIsNew(): void
    {
        $this->replyMessage('Chat is new');
    }

    public function handleTeamIsProcessing(): void
    {
        $this->replyMessage('Chat is processing');
    }

    public function handleTeamSuspended(): void
    {
        $this->replyMessage('Chat is suspended');
    }

    public function handleTeamStopped(): void
    {
        $this->replyMessage('Chat is stopped');
    }

    public function handleTeamHasProblem(): void
    {
        $this->replyMessage('Chat has problem');
    }

    public function handleTeamBlocked(): void
    {
        $this->replyMessage('Chat is blocked');
    }

    public function handleTeamClosed(): void
    {
        $this->replyMessage('Chat is closed');
    }

    // ---

    public function handleTeamParticipantMuted(): void
    {
        $this->replyMessage('You can\'t write messages');
    }

    public function handleTeamParticipantDemoted(): void
    {
        $this->replyMessage('You are demoted');
    }

    public function handleTeamParticipantBanned(): void
    {
        $this->replyMessage('You are blocked');
    }
}
