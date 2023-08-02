<?php

declare(strict_types=1);

namespace Modules\Services\Data\Service;

use App\Data\BaseData;
use Modules\Services\Contracts\Data\Service\AddServiceLogRequestContract;
use Modules\Services\Enums\Service\ServiceLogTypeEnum;

final class AddServiceLogRequest extends BaseData implements AddServiceLogRequestContract
{
    public function __construct(
        public readonly ?ServiceLogTypeEnum $type = ServiceLogTypeEnum::DEFAULT,
        public readonly array $data = [],
    ) {
    }
}
