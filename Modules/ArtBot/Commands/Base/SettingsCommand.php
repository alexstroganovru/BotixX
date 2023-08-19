<?php

declare(strict_types=1);

namespace Modules\ArtBot\Commands\Base;

use Modules\ArtBot\Messages\Settings\ListSettingsMessage;
use Modules\Bot\Commands\AbstractCommand;
use Modules\Bot\Contracts\Command\CommandForGroup;
use Modules\Bot\Contracts\Command\CommandForPrivate;
use Modules\Bot\Messages\Base\DefaultMessage;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantRoleEnum;

class SettingsCommand extends AbstractCommand implements CommandForGroup, CommandForPrivate
{
    protected string $name = 'settings';

    protected array $aliases = ['config'];

    protected string $description = 'Shows user settings';

    protected bool $removeReplyMessage = true;

    public function runToPrivate(): void
    {
        $buttons = []; // TODO: add buttons

        $this->typing()->sendMessage(new ListSettingsMessage(buttons: $buttons));
    }

    public function runToGroup(): void
    {
        $this->typing();

        match ($this->botService->commandHandler()->getTeam()->participant->getRole()) {
            TeamParticipantRoleEnum::OWNER => $this->runToGroupOwner(),
            TeamParticipantRoleEnum::ADMIN => $this->runToGroupAdmin(),
            default => $this->runToGroupDefault(),
        };
    }

    private function runToGroupOwner(): void
    {
        $this->sendMessage(new DefaultMessage(text: 'You owner of team'));
    }

    private function runToGroupAdmin(): void
    {
        $this->sendMessage(new DefaultMessage(text: 'You admin of team'));
    }

    private function runToGroupDefault(): void
    {
        $this->sendMessage(new DefaultMessage(text: 'You user of team'));
    }
}
