<?php

declare(strict_types=1);

namespace Modules\Bot\Messages;

use Modules\Bot\Contracts\Message\KeyboardMessageContract;

abstract class AbstractTextMessageWithMenu extends AbstractTextMessage implements KeyboardMessageContract
{
    use Traits\HasMenu;

    public function getText(): string
    {
        if (empty($this->getButtons()) || ! $this->getKeyboardConfig()->type->addListToTheText()) {
            return $this->text;
        }

        $menuList = $this->getButtonsToText();

        if (str_contains($this->text, $this->replaceList)) {
            return str_replace($this->replaceList, $menuList, $this->text);
        }

        return $this->text."\r\n"."\r\n".$menuList;
    }

    public function toArray(): array
    {
        return [
            'text' => $this->getTextToLanguage(),
            'reply_markup' => $this->getKeyboard(),
        ];
    }
}
