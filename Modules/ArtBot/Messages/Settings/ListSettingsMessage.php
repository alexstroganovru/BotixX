<?php

declare(strict_types=1);

namespace Modules\ArtBot\Messages\Settings;

use Modules\Bot\Messages\AbstractTextMessage;

final class ListSettingsMessage extends AbstractTextMessage
{
    public function __construct(
        public string $text = 'artBot.settings.list.text',
        public array $buttons = [],
    ) {
    }
}
