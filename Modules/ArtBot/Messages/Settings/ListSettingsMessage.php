<?php

declare(strict_types=1);

namespace Modules\ArtBot\Messages\Settings;

use Modules\Bot\Messages\AbstractListMessage;

final class ListSettingsMessage extends AbstractListMessage
{
    public function __construct(
        public string $text = 'artBot.settings.list.text',
        array $list = [],
    ) {
        $this->setList($list);
    }
}
