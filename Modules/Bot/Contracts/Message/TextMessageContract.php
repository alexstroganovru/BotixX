<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Message;

interface TextMessageContract extends MessageContract
{
    public function setText(string $text): self;

    public function getText(): string;

    public function getTextToLanguage(): string;

    public function setReplace(array $replace): self;

    public function getReplace(): array;
}
