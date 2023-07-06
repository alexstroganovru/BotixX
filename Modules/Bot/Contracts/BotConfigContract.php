<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts;

use Modules\Bot\Enums\BotEnum;

interface BotConfigContract
{
    public function getBot(): BotEnum;

    public function getSlug(): string;

    public function commands(): array;

    public function toArray(): array;
}
