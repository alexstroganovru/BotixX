<?php

namespace Modules\Bot\Jobs\Bot\Messaging;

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
        $this->getBotService()->actions()->replyMessage($this->request);
    }
}
