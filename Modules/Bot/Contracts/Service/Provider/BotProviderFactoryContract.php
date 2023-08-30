<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service\Provider;

use Modules\Bot\Entities\Bot\Bot;

interface BotProviderFactoryContract
{
    public function withModel(Bot $bot): self;

    public function make(): BotProviderContract;
}
