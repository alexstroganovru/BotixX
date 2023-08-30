<?php

declare(strict_types=1);

namespace Modules\ArtBot\Dialogs\Chats;

use Modules\Bot\Dialogs\AbstractDialog;
use Telegram\Bot\Objects\Update as TelegramCommandData;

final class ChatServiceListDialog extends AbstractDialog
{
    protected array $steps = ['index'];

    public function index(TelegramCommandData $update): void
    {
        $this->bot->sendMessage([
            'chat_id' => $this->getChatId(),
            'text' => 'Get all services',
        ]);
    }
}
