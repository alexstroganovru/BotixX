<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts;

interface BotWebhookContract
{
    public function handle(): void;

    public function set(string $url): void;
}
