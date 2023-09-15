<?php

declare(strict_types=1);

namespace Modules\ArtBot\Contracts\Service\Command;

use Modules\ArtBot\Data\Settings\GetSettingData;
use Modules\Bot\Contracts\Service\Command\AbstractBotCommandHandlerContract;
use Modules\User\Entities\User\User;
use Modules\UserTeam\Entities\Team\Team;

interface SettingsArtBotCommandHandlerContract extends AbstractBotCommandHandlerContract
{
    public function getSettings(Team $team, User $user): GetSettingData;
}
