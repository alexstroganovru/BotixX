<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Traits;

use Modules\Bot\Data\Command\ButtonData;
use Modules\Bot\Data\Command\KeyboardConfig;
use Modules\Bot\Enums\Message\KeyboardTypeEnum;
use Telegram\Bot\Keyboard\Button as TelegramButton;
use Telegram\Bot\Keyboard\Keyboard as TelegramKeyboard;

trait Keyboard
{
    public function keyboard(array $buttons, KeyboardConfig $config = new KeyboardConfig()): TelegramKeyboard
    {
        return $this->generateKeyboard($buttons, $config);
    }

    public function emptyKeyboard(KeyboardConfig $config): TelegramKeyboard
    {
        $keyboard = TelegramKeyboard::make();

        $config->type->addListToTheText() && $keyboard->inline();

        $keyboard->setResizeKeyboard($config->resizeKeyboard);
        $keyboard->setOneTimeKeyboard($config->isOneTime);
        $keyboard->setIsPersistent($config->isPersistent);
        $keyboard->setSelective($config->selective);

        return $keyboard;
    }

    public function interfaceKeyboard(array $buttons, bool $isOneTime = false): TelegramKeyboard
    {
        return $this->keyboard($buttons, new KeyboardConfig(type: KeyboardTypeEnum::APP, isOneTime: $isOneTime));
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
        return $this->generateKeyboardButton($attributes);
    }

    public function inlineButton(ButtonData $attributes): TelegramButton
    {
        return $this->generateKeyboardButton($attributes);
    }

    protected function generateKeyboardList(array $buttons): array
    {
        return array_map(
            fn (string|array|ButtonData $button): ButtonData => $this->generateButtonData($button),
            array_filter($buttons)
        );
    }

    protected function generateButtonData(string|array|ButtonData $data): ButtonData
    {
        if ($data instanceof ButtonData) {
            return $data;
        }

        is_string($data) && $data = ['text' => $data];

        return ButtonData::from(array_merge($data, ['text' => __($data['text'])]));
    }

    private function generateKeyboard(array $buttons, KeyboardConfig $config): TelegramKeyboard
    {
        $keyboard = $this->emptyKeyboard($config);

        if (! array_is_list($buttons)) {
            $keyboard->row([$this->makeKeyboardButton($buttons)]);

            return $keyboard;
        }

        foreach (array_filter($buttons) as $row) {
            array_is_list($row) ? $keyboard->row($this->makeKeyboardRow($row)) :
                $keyboard->row([$this->makeKeyboardButton($row)]);
        }

        return $keyboard;
    }

    private function makeKeyboardRow(array $row): array
    {
        return array_map(
            fn (string|array|ButtonData $button): array => $this->makeKeyboardButton($button),
            array_filter($row)
        );
    }

    private function generateKeyboardButton(string|array|ButtonData $data): TelegramButton
    {
        return TelegramKeyboard::button(array_filter($this->generateButtonData($data)->toArray()));
    }

    private function makeKeyboardButton(string|array|ButtonData $button): array
    {
        return $this->generateKeyboardButton($button)->toArray();
    }
}
