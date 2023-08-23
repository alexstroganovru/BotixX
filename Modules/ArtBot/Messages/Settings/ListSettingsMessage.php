<?php

declare(strict_types=1);

namespace Modules\ArtBot\Messages\Settings;

use Modules\ArtBot\Messages\AbstractArtBotListMessage;

final class ListSettingsMessage extends AbstractArtBotListMessage
{
    public function __construct(
        public string $text = 'artBot.settings.list.text',
        array $list = [],
    ) {
        $this->setList($list);
    }
}
