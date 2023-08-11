<?php

declare(strict_types=1);

namespace Modules\Bot\Data\Model\Bot;

use App\Data\BaseData;
use Modules\Bot\Contracts\Data\Entity\Bot\AddBotLogRequestContract;
use Modules\Bot\Enums\Bot\BotLogTypeEnum;

final class AddBotLogRequest extends BaseData implements AddBotLogRequestContract
{
    public function __construct(
        public readonly ?BotLogTypeEnum $type = BotLogTypeEnum::DEFAULT,
        public readonly array $data = [],
    ) {
    }
}
