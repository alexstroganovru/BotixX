<?php

declare(strict_types=1);

namespace Modules\ArtBot\Messages\Settings;

use Modules\ArtBot\Messages\AbstractArtBotMessage;

final class ListSettingsMessage extends AbstractArtBotMessage
{
    public function __construct(
        public string $text = 'artBot.settings.list.text',
        public array $buttons = [],
    ) {
    }
}
