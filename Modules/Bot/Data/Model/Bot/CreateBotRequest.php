<?php

declare(strict_types=1);

namespace Modules\Bot\Data\Model\Bot;

use App\Data\BaseData;
use Modules\Bot\Contracts\Data\Entity\Bot\CreateBotRequestContract;
use Modules\Bot\Enums\Bot\BotProviderEnum;
use Modules\Bot\Enums\Bot\BotTypeEnum;

final class CreateBotRequest extends BaseData implements CreateBotRequestContract
{
    public function __construct(
        public readonly BotTypeEnum $type,
        public readonly BotProviderEnum $provider,
    ) {
    }
}
