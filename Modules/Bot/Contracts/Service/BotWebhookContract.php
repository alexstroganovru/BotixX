<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service;

use Modules\Bot\Data\WebhookInfoData;

interface BotWebhookContract
{
    public function handle(): void;

    public function info(): WebhookInfoData;

    public function set(string $url): void;

    public function delete(): void;
}
