<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\AI\OpenAi\GPT\v3;

use Modules\Bot\Commands\AI\OpenAi\GPT\AbstractOpenAiGptCommand;

class OpenAiGpt3InitCommand extends AbstractOpenAiGptCommand
{
    protected string $name = 'gpt3i';

    protected string $description = 'Init OpenAi GPT-3';
}
