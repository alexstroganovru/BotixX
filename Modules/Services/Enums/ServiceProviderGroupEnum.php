<?php

declare(strict_types=1);

namespace Modules\Services\Enums;

use Modules\Services\Exceptions\ServiceProviderGroupActionsNotImplemented;
use Throwable;

enum ServiceProviderGroupEnum: int
{
    case AI = 0;

    public static function allProvider(): array
    {
        return [
            self::AI->value => [
                ServiceProviderEnum::MidJourney,

                ServiceProviderEnum::OpenAI_GPT,
                ServiceProviderEnum::OpenAI_DallE,
            ],
        ];
    }

    public function providers(): array
    {
        try {
            return self::allProvider()[$this->value];
        } catch (Throwable) {
            throw new ServiceProviderGroupActionsNotImplemented();
        }
    }
}
