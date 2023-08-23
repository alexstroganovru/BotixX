<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Message;

use Modules\Bot\Data\Command\KeyboardConfig;
use Telegram\Bot\Keyboard\Keyboard as TelegramKeyboard;

interface KeyboardMessageContract
{
    public function setButtons(array $buttons): self;

    public function getButtons(): array;

    public function getButtonsToText(): string;

    public function getKeyboard(): ?TelegramKeyboard;

    public function getKeyboardConfig(): KeyboardConfig;
}
