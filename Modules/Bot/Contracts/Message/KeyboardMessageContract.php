<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Message;

use Modules\Bot\Data\Command\ButtonData;
use Modules\Bot\Data\Command\KeyboardConfig;
use Telegram\Bot\Keyboard\Keyboard as TelegramKeyboard;

interface KeyboardMessageContract
{
    public function setButtons(array $buttons): self;

    public function getButtons(): array;

    public function getButtonsToText(): string;

    public function generateTextButton(ButtonData $button): string;

    public function setReplaceButtons(array $replace): self;

    public function getReplaceButtons(): array;

    public function getReplaceButtonsWithStaples(): array;

    public function setReplaceList(string $replace): self;

    public function getReplaceList(): string;

    public function getKeyboard(): ?TelegramKeyboard;

    public function getKeyboardConfig(): KeyboardConfig;
}
