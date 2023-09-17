<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service\Provider;

use Modules\Bot\Contracts\Service\Provider\Action\BotChatsActionContract;
use Modules\Bot\Contracts\Service\Provider\Action\BotCommandsActionContract;
use Modules\Bot\Contracts\Service\Provider\Action\BotDialogingActionContract;
use Modules\Bot\Contracts\Service\Provider\Action\BotMessagingActionContract;
use Modules\Bot\Contracts\Service\Provider\Action\BotWebhookActionContract;
use Modules\Bot\Entities\Bot\Bot;

interface BotProviderContract
{
    public function getBot(): Bot;

    public function getClient();

    public function commands(): BotCommandsActionContract;

    public function chats(): BotChatsActionContract;

    public function messaging(): BotMessagingActionContract;

    public function dialoging(): BotDialogingActionContract;

    public function webhook(): BotWebhookActionContract;
}
