<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts;

use Modules\Bot\Enums\BotsEnum;

interface BotConfigContract
{
    public function getBot(): BotsEnum;

    public function getSlug(): string;

    public function commands(): array;

    public function toArray(): array;
}
