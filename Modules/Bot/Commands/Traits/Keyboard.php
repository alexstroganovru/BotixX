<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Traits;

use Modules\Bot\Data\Command\ButtonData;
use Modules\Bot\Data\Command\KeyboardConfig;
use Telegram\Bot\Keyboard\Button as TelegramButton;
use Telegram\Bot\Keyboard\Keyboard as TelegramKeyboard;

trait Keyboard
{
    public function keyboard(array $buttons, KeyboardConfig $config = new KeyboardConfig()): TelegramKeyboard
    {
        return $this->makeKeyboard($buttons, $config);
    }

    public function emptyKeyboard(KeyboardConfig $config): TelegramKeyboard
    {
        $keyboard = TelegramKeyboard::make();

        $config->isInline && $keyboard->inline();

        $keyboard->setResizeKeyboard($config->resizeKeyboard);
        $keyboard->setOneTimeKeyboard($config->isOneTime);
        $keyboard->setIsPersistent($config->isPersistent);
        $keyboard->setSelective($config->selective);

        return $keyboard;
    }

    public function interfaceKeyboard(array $buttons, bool $isOneTime = false): TelegramKeyboard
    {
        return $this->keyboard($buttons, new KeyboardConfig(isInline: false, isOneTime: $isOneTime));
    }

    public function interfaceOneTimeKeyboard(array $buttons): TelegramKeyboard
    {
        return $this->interfaceKeyboard($buttons, isOneTime: true);
    }

    public function inlineKeyboard(array $buttons, bool $isOneTime = false): TelegramKeyboard
    {
        return $this->keyboard($buttons, new KeyboardConfig(isOneTime: $isOneTime));
    }

    public function inlineOneTimeKeyboard(array $buttons): TelegramKeyboard
    {
        return $this->inlineKeyboard($buttons, isOneTime: true);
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

    private function makeKeyboard(array $buttons, KeyboardConfig $config): TelegramKeyboard
    {
        $keyboard = $this->emptyKeyboard($config);

        if (! array_is_list($buttons)) {
            $keyboard->row([$this->generateKeyboardButton($buttons)]);

            return $keyboard;
        }

        foreach (array_filter($buttons) as $row) {
            array_is_list($row) ? $keyboard->row($this->generateKeyboardRow($row)) :
                $keyboard->row([$this->generateKeyboardButton($row)]);
        }

        return $keyboard;
    }

    private function generateKeyboardRow(array $row): array
    {
        return array_map(
            fn (string|array|ButtonData $button): array => $this->generateKeyboardButton($button),
            array_filter($row)
        );
    }

    private function makeKeyboardButton(ButtonData $data): TelegramButton
    {
        return TelegramKeyboard::button(array_filter($data->toArray()));
    }

    private function generateKeyboardButton(string|array|ButtonData $button): array
    {
        is_string($button) && $button = ['text' => $button];

        is_array($button) && $button = ButtonData::from(array_merge($button, ['text' => __($button['text'])]));

        return $this->makeKeyboardButton($button)->toArray();
    }
}
