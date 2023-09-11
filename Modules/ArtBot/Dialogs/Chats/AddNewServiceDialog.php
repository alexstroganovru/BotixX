<?php

declare(strict_types=1);

namespace Modules\ArtBot\Dialogs\Chats;

use Modules\Bot\Dialogs\AbstractDialog;

final class AddNewServiceDialog extends AbstractDialog
{
    public function run(): void
    {
        $this->sendMessage('Add new service');
    }
}
