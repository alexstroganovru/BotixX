<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Command\Traits;

use Modules\UserTeam\Jobs\AddLogToTeam;
use Telegram\Bot\Objects\Update as TelegramCommandData;

trait HasCommandData
{
    private TelegramCommandData $commandData;

    public function setCommandData(TelegramCommandData $commandData): self
    {
        $this->commandData = $commandData;

        return $this;
    }

    public function getCommandData(): TelegramCommandData
    {
        return $this->commandData;
    }

    public function init(TelegramCommandData $commandData): void
    {
        $this->setCommandData($commandData);

        $this->setUser($this->findOrCreateUser());

        $team = $this->repository->identificationAndAddParticipantIfNotFound($this->findOrCreateTeam(), $this->user);

        $this->setTeam($team);

        $this->setLanguage(language: $this->team?->data?->language ?? $this->language);

        AddLogToTeam::dispatch($this->team, $this->commandData->toArray());

        $this->checkAccess();
    }
}
