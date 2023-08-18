<?php

declare(strict_types=1);

namespace Modules\Bot\Messages;

use Modules\Bot\Commands\Traits\Keyboard;
use Modules\Bot\Contracts\Message\TextMessageContract;
use Modules\Bot\Data\Command\KeyboardConfig;
use Telegram\Bot\Keyboard\Keyboard as TelegramKeyboard;

abstract class AbstractTextMessage extends AbstractMessage implements TextMessageContract
{
    use Keyboard;

    public string $text = 'bot.command.notFound';

    public array $buttons = [];

    public KeyboardConfig $keyboardConfig;

    private array $replace = [];

    private bool $keyboardInline = true;

    public function setText(string $text): self
    {
        $this->text = $text;

        return $this;
    }

    public function setButtons(array $buttons): self
    {
        $this->buttons = $buttons;

        return $this;
    }

    public function setReplace(array $replace): self
    {
        $this->replace = $replace;

        return $this;
    }

    public function getText(): string
    {
        return $this->text;
    }

    public function getTextToLanguage(): string
    {
        return __($this->getText(), $this->replace);
    }

    public function getKeyboard(): ?TelegramKeyboard
    {
        return ! empty($this->buttons) ? $this->keyboard($this->buttons, $this->getKeyboardConfig()) : null;
    }

    public function getKeyboardConfig(): KeyboardConfig
    {
        return $this->keyboardConfig ?? new KeyboardConfig();
    }

    public function toArray(): array
    {
        return [
            'text' => $this->getTextToLanguage(),
            'reply_markup' => $this->getKeyboard(),
        ];
    }
}
