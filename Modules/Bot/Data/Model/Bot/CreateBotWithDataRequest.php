<?php

declare(strict_types=1);

namespace Modules\Bot\Data\Model\Bot;

use App\Data\BaseData;
use Modules\Bot\Contracts\Data\Entity\Bot\CreateBotWithDataRequestContract;
use Modules\Bot\Enums\Bot\BotProviderEnum;
use Modules\Bot\Enums\Bot\BotTypeEnum;

final class CreateBotWithDataRequest extends BaseData implements CreateBotWithDataRequestContract
{
    public function __construct(
        public readonly BotTypeEnum $type,
        public readonly BotProviderEnum $provider,
        public readonly string $token,
        public readonly string $title = '',
        public readonly string $description = '',
        public readonly ?array $config = [],
        public readonly ?array $commands = [],
    ) {
    }
}
