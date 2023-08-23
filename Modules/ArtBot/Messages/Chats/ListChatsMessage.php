<?php

declare(strict_types=1);

namespace Modules\ArtBot\Messages\Chats;

use Illuminate\Support\Collection;
use Modules\Bot\Data\Command\ButtonData;
use Modules\Bot\Messages\AbstractListMessage;
use Modules\UserTeam\Entities\Team\Team;

final class ListChatsMessage extends AbstractListMessage
{
    public function __construct(
        public Collection $list,
        public string $text = 'artBot.chats.list.text',
    ) {
    }

    public function prepareListElement($element): ButtonData
    {
        if ($element instanceof Team) {
            return ButtonData::from([
                'text' => $element->data->title,
                'callback_data' => "chats:{$element->getSlug()}",
            ]);
        }

        return parent::prepareListElement($element);
    }
}
