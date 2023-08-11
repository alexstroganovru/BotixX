<?php

namespace Modules\Bot\Jobs\Bot\Messaging;

use Modules\Bot\Contracts\Data\Job\Bot\Messaging\ForwardMessageRequestContract;
use Modules\Bot\Entities\Bot\Bot;

final class ForwardMessageToBot extends AbstractBotMessageJob
{
    public function __construct(
        public readonly Bot $bot,
        public readonly ForwardMessageRequestContract $request,
    ) {
    }

    public function handle(): void
    {
        $this->getBotService()->actions()->forwardMessage($this->request);
    }
}
