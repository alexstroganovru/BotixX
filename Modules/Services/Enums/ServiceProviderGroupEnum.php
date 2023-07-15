<?php

declare(strict_types=1);

namespace Modules\Services\Enums;

enum ServiceProviderGroupEnum: int
{
    case AI = 0;

    public static function list(): array
    {
        return [
            self::AI->value => ServiceProviderEnum::cases(),
        ];
    }
}
