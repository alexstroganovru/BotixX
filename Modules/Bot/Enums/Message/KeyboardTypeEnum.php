<?php

declare(strict_types=1);

namespace Modules\Bot\Enums\Message;

enum KeyboardTypeEnum: int
{
    case HYBRID = 0;

    case INLINE = 1;
    case APP = 2;

    case TEXT = 3;

    public function addListToTheText(): bool
    {
        return ! in_array($this->value, [self::HYBRID, self::TEXT], true);
    }

    public function addListToTheKeyboard(): bool
    {
        return ! in_array($this->value, [self::HYBRID, self::INLINE, self::APP], true);
    }
}
