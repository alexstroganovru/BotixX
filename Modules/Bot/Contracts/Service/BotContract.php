<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service;

interface BotContract
{
    public static function default(): self;

    public function config(): BotConfigContract;

    public function webhook(): BotWebhookContract;
}
