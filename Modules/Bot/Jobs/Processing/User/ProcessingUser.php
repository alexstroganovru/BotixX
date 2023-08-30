<?php

namespace Modules\Bot\Jobs\Processing\User;

use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Jobs\AbstractBotJob;
use Modules\User\Entities\User\User;

final class ProcessingUser extends AbstractBotJob
{
    public function __construct(
        public readonly Bot $bot,
        public readonly User $user,
    ) {
    }

    public function handle(): void
    {
        $this->getBotService()->commandHandler()->init()->processingUser($this->user);
    }
}
