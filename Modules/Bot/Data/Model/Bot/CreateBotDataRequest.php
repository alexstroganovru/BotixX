<?php

declare(strict_types=1);

namespace Modules\Bot\Data\Model\Bot;

use App\Data\BaseData;
use Modules\Bot\Contracts\Data\Entity\Bot\CreateBotDataRequestContract;

final class CreateBotDataRequest extends BaseData implements CreateBotDataRequestContract
{
    public function __construct(
        public readonly string $token,
        public readonly string $title = '',
        public readonly string $description = '',
        public readonly ?array $config = [],
        public readonly ?array $commands = [],
    ) {
    }
}
