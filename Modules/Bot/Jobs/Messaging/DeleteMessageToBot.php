<?php

namespace Modules\Bot\Jobs\Messaging;

use Modules\Bot\Contracts\Data\Job\Bot\Messaging\DeleteMessageRequestContract;
use Modules\Bot\Entities\Bot\Bot;

final class DeleteMessageToBot extends AbstractBotMessageJob
{
    public function __construct(
        public readonly Bot $bot,
        public readonly DeleteMessageRequestContract $request,
    ) {
    }

    public function handle(): void
    {
        $this->getBotService()->provider()->messaging()->deleteMessage($this->request);
    }
}
