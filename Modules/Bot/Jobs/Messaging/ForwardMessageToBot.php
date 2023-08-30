<?php

namespace Modules\Bot\Jobs\Messaging;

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
        $this->getBotService()->provider()->messaging()->forwardMessage($this->request);
    }
}
