<?php

declare(strict_types=1);

namespace Modules\Services\Enums\Service;

use InvalidArgumentException;
use Modules\Services\Exceptions\ServiceProviderGroupActionsNotImplemented;
use Throwable;

enum ServiceProviderGroupEnum: int
{
    case MESSAGES = 0;
    case AI = 1;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'messages' => self::MESSAGES,
            'ai' => self::AI,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::MESSAGES => 'messages',
            self::AI => 'ai',
            default => throw new InvalidArgumentException(),
        };
    }

    public static function allProvider(): array
    {
        return [
            self::AI->value => [
                ServiceProviderEnum::MID_JOURNEY,

                ServiceProviderEnum::OPENAI_GPT,
                ServiceProviderEnum::OPENAI_DALL_E,
            ],
            self::MESSAGES->value => [
                ServiceProviderEnum::TELEGRAM,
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
