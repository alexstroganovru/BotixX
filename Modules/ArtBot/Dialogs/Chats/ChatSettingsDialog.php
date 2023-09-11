<?php

declare(strict_types=1);

namespace Modules\ArtBot\Dialogs\Chats;

use Modules\ArtBot\Dialogs\AbstractArtBotDialog;

final class ChatSettingsDialog extends AbstractArtBotDialog
{
    public function run(): void
    {
        $this->sendMessage('Get chat settings');
    }
}
