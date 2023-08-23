<?php

declare(strict_types=1);

namespace Modules\Bot\Messages;

use Modules\Bot\Commands\Traits\Keyboard;
use Modules\Bot\Contracts\Message\TextMessageContract;
use Modules\Bot\Data\Command\ButtonData;
use Modules\Bot\Data\Command\KeyboardConfig;
use Telegram\Bot\Keyboard\Keyboard as TelegramKeyboard;

abstract class AbstractTextMessage extends AbstractMessage implements TextMessageContract
{
    use Keyboard;

    public string $text = 'bot.command.notFound';

    public array $buttons = [];

    public KeyboardConfig $keyboardConfig;

    protected array $replace = [];

    protected string $replaceList = '{{LIST}}';

    public function setText(string $text): self
    {
        $this->text = $text;

        return $this;
    }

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

    public function setReplace(array $replace): self
    {
        $this->replace = $replace;

        return $this;
    }

    public function getTextToLanguage(): string
    {
        return __($this->getText(), $this->getReplace());
    }

    public function getReplace(): array
    {
        return $this->replace;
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
        ! $this->keyboardConfig && $this->keyboardConfig = new KeyboardConfig();

        return $this->keyboardConfig;
    }

    public function toArray(): array
    {
        return [
            'text' => $this->getTextToLanguage(),
            'reply_markup' => $this->getKeyboard(),
        ];
    }
}
