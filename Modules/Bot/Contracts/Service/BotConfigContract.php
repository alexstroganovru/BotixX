<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service;

use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Enums\Bot\BotProviderEnum;
use Modules\Bot\Enums\Bot\BotTypeEnum;

interface BotConfigContract
{
    public static function fromModel(Bot $bot): self;

    public function getProvider(): BotProviderEnum;

    public function getType(): BotTypeEnum;

    public function commands(): array;

    public function callbackCommands(): array;

    public function toArray(): array;
}
