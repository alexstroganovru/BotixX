<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Traits;

trait HandleErrorsTeam
{
    public function handleTeamIsNew(): void
    {
        $this->replyMessage(__('Chat is new'));
    }

    public function handleTeamIsProcessing(): void
    {
        $this->replyMessage(__('Chat is processing'));
    }

    public function handleTeamSuspended(): void
    {
        $this->replyMessage(__('Chat is suspended'));
    }

    public function handleTeamStopped(): void
    {
        $this->replyMessage(__('Chat is stopped'));
    }

    public function handleTeamHasProblem(): void
    {
        $this->replyMessage(__('An error occurred while working with the chat. I have temporarily suspended access. I\'ll check everything soon and give you access back'));
    }

    public function handleTeamBlocked(): void
    {
        $this->replyMessage(__('Chat is blocked'));
    }

    public function handleTeamClosed(): void
    {
        $this->replyMessage(__('Chat is closed'));
    }

    // ---

    public function handleTeamParticipantMuted(): void
    {
        $this->replyMessage(__('You can\'t write messages'));
    }

    public function handleTeamParticipantDemoted(): void
    {
        $this->replyMessage(__('You are demoted'));
    }

    public function handleTeamParticipantBanned(): void
    {
        $this->replyMessage(__('You are blocked'));
    }
}
