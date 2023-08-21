<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\AI\OpenAi\GPT;

class OpenAiGptCommand extends AbstractOpenAiGptCommand
{
    protected string $name = 'gpt';

    protected string $description = 'OpenAi GPT';

    protected string $pattern = '{version} {command} {text}';
}
