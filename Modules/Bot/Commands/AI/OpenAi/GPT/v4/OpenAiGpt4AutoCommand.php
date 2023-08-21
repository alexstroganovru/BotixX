<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\AI\OpenAi\GPT\v4;

use Modules\Bot\Commands\AI\OpenAi\GPT\AbstractOpenAiGptCommand;

class OpenAiGpt4AutoCommand extends AbstractOpenAiGptCommand
{
    protected string $name = 'gpt4a';

    protected string $description = 'Auto OpenAi GPT-4';
}
