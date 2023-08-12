<?php

namespace Modules\Bot\Jobs;

use App\Jobs\AbstractJob;
use Modules\Bot\Contracts\Repository\BotRepositoryContract;
use Modules\Bot\Data\Model\Bot\AddBotLogRequest;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Enums\Bot\BotLogTypeEnum;

final class AddLogToBot extends AbstractJob
{
    public function __construct(
        public readonly Bot $bot,
        public readonly array $data,
        public readonly ?BotLogTypeEnum $type = BotLogTypeEnum::DEFAULT,
    ) {
    }

    public function handle(BotRepositoryContract $repository): void
    {
        $repository->addLog(
            $this->bot,
            AddBotLogRequest::from([
                'type' => $this->type,
                'data' => $this->data,
            ])
        );
    }
}
