<?php

namespace Modules\Bot\Jobs\Messaging;

use Modules\Bot\Contracts\Data\Job\Bot\Messaging\ReplyMessageRequestContract;
use Modules\Bot\Entities\Bot\Bot;

final class ReplyMessageToBot extends AbstractBotMessageJob
{
    public function __construct(
        public readonly Bot $bot,
        public readonly ReplyMessageRequestContract $request,
    ) {
    }

    public function handle(): void
    {
        $this->getBotService()->provider()->messaging()->replyMessage($this->request);
    }
}
