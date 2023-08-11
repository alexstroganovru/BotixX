<?php

namespace Modules\Bot\Jobs\Bot\Processing;

use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Jobs\Bot\AbstractBotJob;
use Modules\User\Entities\User\User;

final class LinkingUserToBot extends AbstractBotJob
{
    public function __construct(
        public readonly Bot $bot,
        public readonly User $user,
    ) {
    }

    public function handle(): void
    {
        $this->getBotService()->processHandler()->linkingUserToBot($this->user);
    }
}
