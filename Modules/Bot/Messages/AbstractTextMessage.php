<?php

declare(strict_types=1);

namespace Modules\Bot\Messages;

use Modules\Bot\Contracts\Message\TextMessageContract;
use Telegram\Bot\Helpers\Emojify;

abstract class AbstractTextMessage extends AbstractMessage implements TextMessageContract
{
    public string $text = 'bot.command.notFound';

    protected array $replace = [];

    public function setText(string $text): self
    {
        $this->text = $text;

        return $this;
    }

    public function getText(): string
    {
        return $this->text;
    }

    public function setReplace(array $replace): self
    {
        $this->replace = $replace;

        return $this;
    }

    public function getTextToLanguage(): string
    {
        return Emojify::text(__($this->getText(), $this->getReplace()));
    }

    public function getReplace(): array
    {
        return $this->replace;
    }

    public function toArray(): array
    {
        return ['text' => $this->getTextToLanguage()];
    }
}
