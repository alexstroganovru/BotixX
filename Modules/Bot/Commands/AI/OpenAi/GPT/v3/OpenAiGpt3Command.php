<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\AI\OpenAi\GPT\v3;

use Modules\Bot\Commands\AI\OpenAi\GPT\AbstractOpenAiGptCommand;

class OpenAiGpt3Command extends AbstractOpenAiGptCommand
{
    protected string $name = 'gpt3';

    protected string $description = 'OpenAi GPT-3';

    protected string $pattern = '{command} {prompt}';
}
