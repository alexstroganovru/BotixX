<?php

declare(strict_types=1);

namespace Modules\Bot\Messages;

use Modules\Bot\Contracts\Message\KeyboardMessageContract;
use Telegram\Bot\Helpers\Emojify;

abstract class AbstractTextMessageWithMenu extends AbstractTextMessage implements KeyboardMessageContract
{
    use Traits\HasMenu;

    public function getText(): string
    {
        return $this->addMenuOnText($this->text);
    }

    public function getTextToLanguage(): string
    {
        return $this->addMenuOnText(Emojify::text(__($this->text, $this->getReplace())));
    }

    public function toArray(): array
    {
        return [
            'text' => $this->getTextToLanguage(),
            'reply_markup' => $this->getKeyboard(),
        ];
    }

    private function addMenuOnText(string $text): string
    {
        if (empty($this->getButtons()) || ! $this->getKeyboardConfig()->type->addListToText()) {
            return $text;
        }

        $menuList = $this->getButtonsToText();

        if (str_contains($text, $this->getReplaceList())) {
            return str_replace($this->getReplaceList(), $menuList, $text);
        }

        return $text."\r\n"."\r\n".$menuList;
    }
}
