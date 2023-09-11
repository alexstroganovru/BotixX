<?php

declare(strict_types=1);

namespace Modules\Bot\Messages\Traits;

use Modules\Bot\Commands\Traits\HasKeyboard;
use Modules\Bot\Data\Command\ButtonData;
use Modules\Bot\Data\Command\KeyboardConfig;
use Telegram\Bot\Helpers\Emojify;
use Telegram\Bot\Keyboard\Keyboard as TelegramKeyboard;
use Throwable;

trait HasMenu
{
    use HasKeyboard;

    public array $buttons = [];

    public KeyboardConfig $keyboardConfig;

    protected array $replaceButtons = [];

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
            fn (ButtonData $button): string => $this->generateTextButton($button),
            $this->generateKeyboardList($this->getButtons())
        ));
    }

    public function generateTextButton(ButtonData $button): string
    {
        return '- **'.Emojify::text($button->text).'**';
    }

    public function setReplaceButtons(array $replace): self
    {
        $this->replaceButtons = $replace;

        return $this;
    }

    public function getReplaceButtons(): array
    {
        return array_filter($this->replaceButtons);
    }

    public function getReplaceButtonsWithStaples(): array
    {
        $replace = $this->getReplaceButtons();
        if (empty($replace)) {
            return $replace;
        }

        $replaceWithStaples = [];
        foreach ($replace as $key => $value) {
            $replaceWithStaples['{{'.$key.'}}'] = $value;
        }

        return $replaceWithStaples;
    }

    public function setReplaceList(string $replace): self
    {
        $this->replaceList = $replace;

        return $this;
    }

    public function getReplaceList(): string
    {
        return $this->replaceList;
    }

    public function getKeyboard(): ?TelegramKeyboard
    {
        if (empty($this->getButtons()) || ! $this->getKeyboardConfig()->type->addListToKeyboard()) {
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
