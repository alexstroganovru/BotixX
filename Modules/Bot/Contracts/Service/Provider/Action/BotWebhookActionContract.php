<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service\Provider\Action;

use Modules\Bot\Data\WebhookInfoData;

interface BotWebhookActionContract
{
    public function handle(): void;

    public function info(): WebhookInfoData;

    public function set(string $url): void;

    public function delete(): void;
}
