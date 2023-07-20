<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service;

use Modules\Bot\Enums\BotEnum;
use Modules\Bot\Enums\BotProviderEnum;

interface BotConfigContract
{
    public function getBot(): BotEnum;

    public function getProvider(): BotProviderEnum;

    public function getSlug(): string;

    public function commands(): array;

    public function toArray(): array;
}
