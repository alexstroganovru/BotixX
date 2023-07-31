<?php

declare(strict_types=1);

namespace Modules\Bot\Enums\Bot;

use InvalidArgumentException;
use Modules\ArtBot\Services\ArtBotConfig;
use Modules\BotixxBot\Services\BotixxConfig;
use Modules\DefaultBot\Services\DefaultConfig;

enum BotTypeEnum: int
{
    case DEFAULT = 0;
    case BOTIXX = 1;
    case ART_BOT = 2;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'default' => self::DEFAULT,
            'botix_x', 'botixX', 'botixx' => self::BOTIXX,
            'artbot', 'artBot', 'art_bot' => self::ART_BOT,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::DEFAULT => 'default',
            self::BOTIXX => 'botixx',
            self::ART_BOT => 'art_bot',
            default => throw new InvalidArgumentException(),
        };
    }

    public function getConfigClass(): ?string
    {
        return match ($this) {
            self::BOTIXX => BotixxConfig::class,
            self::ART_BOT => ArtBotConfig::class,
            default => DefaultConfig::class,
        };
    }
}
