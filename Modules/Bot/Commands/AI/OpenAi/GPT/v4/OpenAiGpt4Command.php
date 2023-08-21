<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\AI\OpenAi\GPT\v4;

use Modules\Bot\Commands\AI\OpenAi\GPT\AbstractOpenAiGptCommand;

class OpenAiGpt4Command extends AbstractOpenAiGptCommand
{
    protected string $name = 'gpt4';

    protected string $description = 'OpenAi GPT-4';

    protected string $pattern = '{command} {prompt}';
}
