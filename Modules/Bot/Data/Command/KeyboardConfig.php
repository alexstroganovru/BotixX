<?php

declare(strict_types=1);

namespace Modules\Bot\Data\Command;

use App\Data\BaseData;
use Modules\Bot\Enums\Message\KeyboardTypeEnum;

final class KeyboardConfig extends BaseData
{
    public function __construct(
        public readonly KeyboardTypeEnum $type = KeyboardTypeEnum::INLINE,
        public readonly bool $isOneTime = false,
        public readonly bool $resizeKeyboard = true,
        public readonly bool $isPersistent = false,
        public readonly bool $selective = false,
    ) {
    }
}
