<?php

namespace Modules\Bot\Jobs\Messaging;

use Modules\Bot\Contracts\Data\Job\Bot\Messaging\CopyMessageRequestContract;
use Modules\Bot\Entities\Bot\Bot;

final class CopyMessageToBot extends AbstractBotMessageJob
{
    public function __construct(
        public readonly Bot $bot,
        public readonly CopyMessageRequestContract $request,
    ) {
    }

    public function handle(): void
    {
        $this->getBotService()->provider()->messaging()->copyMessage($this->request);
    }
}
