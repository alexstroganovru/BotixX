<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\AI\OpenAi\GPT\v4;

use Modules\Bot\Commands\AI\OpenAi\GPT\AbstractOpenAiGptCommand;

class OpenAiGpt4InitCommand extends AbstractOpenAiGptCommand
{
    protected string $name = 'gpt4i';

    protected string $description = 'Init OpenAi GPT-4';
}
