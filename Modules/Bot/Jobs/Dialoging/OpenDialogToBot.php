<?php

namespace Modules\Bot\Jobs\Dialoging;

use Modules\Bot\Contracts\Data\Job\Bot\Dialoging\OpenDialogRequestContract;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Jobs\Messaging\AbstractBotMessageJob;

final class OpenDialogToBot extends AbstractBotMessageJob
{
    public function __construct(
        public readonly Bot $bot,
        public readonly OpenDialogRequestContract $request,
    ) {
    }

    public function handle(): void
    {
        $this->getBotService()->provider()->dialoging()->openDialog($this->request);
    }
}
