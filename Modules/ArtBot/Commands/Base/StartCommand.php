<?php

declare(strict_types=1);

namespace Modules\ArtBot\Commands\Base;

use Modules\ArtBot\Messages\Start\StartChannelMessage;
use Modules\ArtBot\Messages\Start\StartGroupMessage;
use Modules\ArtBot\Messages\Start\StartPrivateMessage;
use Modules\Bot\Commands\AbstractCommand;
use Modules\Bot\Exceptions\Command\BotChatTypeNotInit;
use Modules\UserTeam\Enums\Team\TeamTypeEnum;

class StartCommand extends AbstractCommand
{
    protected string $name = 'start';

    protected array $aliases = ['restart'];

    protected string $description = 'Start/restart of the bot';

    protected bool $removeReplyMessage = true;

    public function run(): void
    {
        $this->typing();

        match (TeamTypeEnum::fromTelegramChatType($this->getChat()->type)) {
            TeamTypeEnum::PRIVATE => $this->sendMessage(new StartPrivateMessage()),
            TeamTypeEnum::CHANNEL => $this->sendMessage(new StartChannelMessage()),
            TeamTypeEnum::GROUP => $this->sendMessage(new StartGroupMessage()),
            default => throw new BotChatTypeNotInit(),
        };
    }
}
