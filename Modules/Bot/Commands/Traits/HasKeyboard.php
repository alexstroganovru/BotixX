<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Traits;

use Modules\Bot\Data\Command\ButtonData;
use Modules\Bot\Data\Command\KeyboardConfig;
use Modules\Bot\Enums\Message\KeyboardTypeEnum;
use Telegram\Bot\Helpers\Emojify;
use Telegram\Bot\Keyboard\Button as TelegramButton;
use Telegram\Bot\Keyboard\Keyboard as TelegramKeyboard;

trait HasKeyboard
{
    public function keyboard(array $buttons, KeyboardConfig $config = new KeyboardConfig()): TelegramKeyboard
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

    public function emptyKeyboard(KeyboardConfig $config): TelegramKeyboard
    {
        $keyboard = TelegramKeyboard::make();

        $config->type->addListToInline() && $keyboard->inline();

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
        $listButtons = [];

        if (! array_is_list($buttons)) {
            $listButtons[] = $this->generateButtonData($buttons);

            return $listButtons;
        }

        foreach (array_filter($buttons) as $row) {
            if (array_is_list($row)) {
                foreach ($row as $item) {
                    $listButtons[] = $this->generateButtonData($item);
                }

                continue;
            }

            $listButtons[] = $this->generateButtonData($row);
        }

        return $listButtons;
    }

    protected function generateButtonData(string|array|ButtonData $data): ButtonData
    {
        if ($data instanceof ButtonData) {
            return $data;
        }

        is_string($data) && $data = ['text' => $data];

        return $this->replaceButtonData(ButtonData::from($data));
    }

    protected function replaceButtonData(ButtonData $data): ButtonData
    {
        $replace = $this->getReplaceButtons();

        $data->text = Emojify::text(__($data->text, $replace));

        if (! empty($replace)) {
            $withStaples = $this->getReplaceButtonsWithStaples();
            $withStaplesKeys = array_keys($withStaples);
            $withStaplesValues = array_values($withStaples);

            $data->url && $data->url =
                str_replace($withStaplesKeys, $withStaplesValues, $data->url);

            $data->callback_data && $data->callback_data =
                str_replace($withStaplesKeys, $withStaplesValues, $data->callback_data);
        }

        return $data;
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
