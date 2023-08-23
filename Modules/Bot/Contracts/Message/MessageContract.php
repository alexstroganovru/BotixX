<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Message;

use Modules\Bot\Data\Command\KeyboardConfig;
use Telegram\Bot\Keyboard\Keyboard as TelegramKeyboard;

interface MessageContract
{
    public function setText(string $text): self;

    public function getText(): string;

    public function getTextToLanguage(): string;

    public function setButtons(array $buttons): self;

    public function getButtons(): array;

    public function getButtonsToText(): string;

    public function setReplace(array $replace): self;

    public function getReplace(): array;

    public function getKeyboard(): ?TelegramKeyboard;

    public function getKeyboardConfig(): KeyboardConfig;

    public function toArray(): array;
}
