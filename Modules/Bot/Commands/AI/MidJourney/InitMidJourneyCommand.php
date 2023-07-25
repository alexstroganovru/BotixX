<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\AI\MidJourney;

use Modules\Bot\Commands\AbstractCommand;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\Reply\ReplyMessageRequest;

class InitMidJourneyCommand extends AbstractCommand
{
    protected string $name = 'midjourney:init';

    protected array $aliases = ['midJourney:init', 'mj:init'];

    protected string $description = 'Add new Mid-Journey account';

    protected string $pattern = '{apiKey} {channel_id} {?user_id} {?guild_id}';

    public function run(): void
    {
        $arguments = $this->getArguments();

        // TODO: Add DataRequest

        $this->replyMessage(
            ReplyMessageRequest::from([
                'text' => $this->getDescription(),
            ])
        );
    }
}
