<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts;

interface BotContract
{
    public function config(): BotConfigContract;

    public function webhook(): void;
}
