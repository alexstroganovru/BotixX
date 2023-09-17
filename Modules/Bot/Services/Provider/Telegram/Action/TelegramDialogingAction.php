<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Provider\Telegram\Action;

use AlexStroganovRu\TelegramBotDialogs\Dialog as TelegramDialog;
use AlexStroganovRu\TelegramBotDialogs\DialogManager as TelegramDialogClient;
use Modules\Bot\Contracts\Data\Job\Bot\Dialoging\OpenDialogRequestContract;
use Modules\Bot\Contracts\Dialog\DialogContract;
use Modules\Bot\Contracts\Service\Provider\Action\BotDialogingActionContract;
use Modules\Bot\Entities\Bot\Bot;
use Telegram\Bot\Api as TelegramClient;

final readonly class TelegramDialogingAction implements BotDialogingActionContract
{
    public function __construct(
        private Bot $bot,
        private TelegramClient $client,
        private TelegramDialogClient $dialogClient,
    ) {
    }

    public function openDialog(OpenDialogRequestContract $request): void
    {
        /** @var DialogContract|TelegramDialog $dialog */
        $dialog = new $request->dialog($request->chat_id, $this->client);

        $this->dialogClient->activate($dialog);
    }
}
