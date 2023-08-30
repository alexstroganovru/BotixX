<?php

namespace Modules\Bot\Jobs\Messaging;

use Modules\Bot\Contracts\Data\Job\Bot\Messaging\SendMessageRequestContract;
use Modules\Bot\Entities\Bot\Bot;

final class SendMessageToBot extends AbstractBotMessageJob
{
    public function __construct(
        public readonly Bot $bot,
        public readonly SendMessageRequestContract $request,
    ) {
    }

    public function handle(): void
    {
        $this->getBotService()->provider()->messaging()->sendMessage($this->request);
    }
}
