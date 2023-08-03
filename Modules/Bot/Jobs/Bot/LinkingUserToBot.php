<?php

namespace Modules\Bot\Jobs\Bot;

use Modules\Bot\Entities\Bot\Bot;
use Modules\User\Entities\User\User;

final class LinkingUserToBot extends AbstractBotJob
{
    public function __construct(
        private readonly Bot $bot,
        private readonly User $user,
    ) {
    }

    public function handle(): void
    {
        $this->getBotService()->processHandler()->linkingUserToBot($this->user);
    }
}
