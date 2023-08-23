<?php

declare(strict_types=1);

namespace Modules\ArtBot\Messages\Chats;

use Illuminate\Support\Collection;
use Modules\ArtBot\Messages\AbstractArtBotListMessage;
use Modules\Bot\Data\Command\ButtonData;
use Modules\Bot\Data\Command\KeyboardConfig;
use Modules\Bot\Enums\Message\KeyboardTypeEnum;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\TeamTypeEnum;

final class ListChatsMessage extends AbstractArtBotListMessage
{
    public function __construct(
        public Collection $list,
        public string $text = 'artBot.chats.list.text',
        public KeyboardConfig $keyboardConfig = new KeyboardConfig(type: KeyboardTypeEnum::INLINE),
    ) {
    }

    public function prepareListElement($element): ButtonData
    {
        if ($element instanceof Team) {
            return ButtonData::from([
                'text' => $element->data->type === TeamTypeEnum::PRIVATE ?
                    'artBot.chats.personal' : $element->data->title,
                'callback_data' => "chats:{$element->getSlug()}",
            ]);
        }

        return parent::prepareListElement($element);
    }
}
