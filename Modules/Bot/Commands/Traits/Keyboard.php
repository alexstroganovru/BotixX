<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Traits;

use InvalidArgumentException;
use Modules\Bot\Data\Commands\ButtonData;
use Telegram\Bot\Keyboard\Button as TelegramButton;
use Telegram\Bot\Keyboard\Keyboard as TelegramKeyboard;

trait Keyboard
{
    public function keyboard(array $buttons, bool $isInline = false): TelegramKeyboard
    {
        return $this->makeKeyboard($buttons, $isInline);
    }

    public function inlineKeyboard(array $buttons): TelegramKeyboard
    {
        return $this->makeKeyboard($buttons, isInline: true);
    }

    public function removeKeyboard(): TelegramKeyboard
    {
        return TelegramKeyboard::remove();
    }

    public function button(ButtonData $attributes): TelegramButton
    {
        return $this->makeButton($attributes);
    }

    public function inlineButton(ButtonData $attributes): TelegramButton
    {
        return $this->makeButton($attributes);
    }

    private function makeKeyboard(array $buttons, bool $isInline = false): TelegramKeyboard
    {
        $keyboard = TelegramKeyboard::make();

        $isInline && $keyboard->inline();

        foreach (array_filter($buttons) as $row) {
            ! is_array($row) && throw new InvalidArgumentException('Row must be an array');

            $keyboard->row(array_filter($row));
        }

        return $keyboard;
    }

    private function makeButton(ButtonData $attributes): TelegramButton
    {
        return TelegramKeyboard::button(array_filter($attributes->toArray()));
    }
}
