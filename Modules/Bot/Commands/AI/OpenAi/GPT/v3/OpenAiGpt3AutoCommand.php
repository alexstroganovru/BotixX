<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\AI\OpenAi\GPT\v3;

use Modules\Bot\Commands\AI\OpenAi\GPT\AbstractOpenAiGptCommand;

class OpenAiGpt3AutoCommand extends AbstractOpenAiGptCommand
{
    protected string $name = 'gpt3a';

    protected string $description = 'Auto OpenAi GPT-3';
}
