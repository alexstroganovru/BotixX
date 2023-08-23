<?php

declare(strict_types=1);

namespace Modules\Bot\Messages\Traits;

use Modules\Bot\Commands\Traits\Keyboard;
use Modules\Bot\Data\Command\ButtonData;
use Modules\Bot\Data\Command\KeyboardConfig;
use Telegram\Bot\Keyboard\Keyboard as TelegramKeyboard;

trait HasMenu
{
    use Keyboard;

    public array $buttons = [];

    public KeyboardConfig $keyboardConfig;

    protected string $replaceList = '{{LIST}}';

    public function setButtons(array $buttons): self
    {
        $this->buttons = $buttons;

        return $this;
    }

    public function getButtons(): array
    {
        return $this->buttons;
    }

    public function getButtonsToText(): string
    {
        return implode("\r\n", array_map(
            static fn (ButtonData $button): string => '• '.$button->text,
            $this->generateKeyboardList($this->getButtons())
        ));
    }

    public function getKeyboard(): ?TelegramKeyboard
    {
        if (empty($this->getButtons()) || ! $this->getKeyboardConfig()->type->addListToTheKeyboard()) {
            return null;
        }

        return $this->keyboard($this->getButtons(), $this->getKeyboardConfig());
    }

    public function getKeyboardConfig(): KeyboardConfig
    {
        try {
            return $this->keyboardConfig;
        } catch (Throwable) {
            return $this->keyboardConfig = new KeyboardConfig();
        }
    }
}
