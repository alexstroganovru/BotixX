<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Traits;

use InvalidArgumentException;
use Modules\Bot\Data\Command\ButtonData;
use Telegram\Bot\Keyboard\Button as TelegramButton;
use Telegram\Bot\Keyboard\Keyboard as TelegramKeyboard;

trait Keyboard
{
    public function emptyKeyboard(bool $isInline = false): TelegramKeyboard
    {
        $keyboard = TelegramKeyboard::make();

        $isInline && $keyboard->inline();

        return $keyboard;
    }

    public function emptyInlineKeyboard(): TelegramKeyboard
    {
        return $this->emptyKeyboard(isInline: true);
    }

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
        return $this->makeKeyboardButton($attributes);
    }

    public function inlineButton(ButtonData $attributes): TelegramButton
    {
        return $this->makeKeyboardButton($attributes);
    }

    private function makeKeyboard(array $buttons, bool $isInline = false): TelegramKeyboard
    {
        $keyboard = $this->emptyKeyboard($isInline);

        try {
            foreach (array_filter($buttons) as $row) {
                ! is_array($row) && throw new InvalidArgumentException();

                $keyboard->row($this->generateKeyboardRow($row));
            }
        } catch (InvalidArgumentException) {
            $keyboard->row($this->generateKeyboardRow($buttons));
        }

        return $keyboard;
    }

    private function generateKeyboardRow(array $row): array
    {
        return array_map(
            fn (array|string|TelegramButton $button): TelegramButton => $this->generateKeyboardButton($button),
            array_filter($row)
        );
    }

    private function makeKeyboardButton(ButtonData $attributes): TelegramButton
    {
        return TelegramKeyboard::button(array_filter($attributes->toArray()));
    }

    private function generateKeyboardButton(array|string|TelegramButton $button): TelegramButton
    {
        if ($button instanceof TelegramButton) {
            return $button;
        }

        is_string($button) && $button = ['text' => $button];

        return $this->makeKeyboardButton(ButtonData::from(array_merge($button, ['text' => __($button['text'])])));
    }
}
