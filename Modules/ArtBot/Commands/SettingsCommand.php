<?php

declare(strict_types=1);

namespace Modules\ArtBot\Commands;

use Modules\ArtBot\Contracts\Service\Command\SettingsArtBotCommandHandlerContract;
use Modules\ArtBot\Exceptions\Command\ChatNotFound;
use Modules\ArtBot\Messages\Alert\Bot\ArtBotParticipantNotInitializeAlert;
use Modules\ArtBot\Messages\Settings\ListSettingsMessage;
use Modules\ArtBot\Messages\Settings\SendSettingsToPrivateChatMessage;
use Modules\Bot\Commands\AbstractCommand;
use Modules\Bot\Exceptions\Command\BotParticipantNotFound;
use Modules\Bot\Messages\Alert\FatalErrorAlert;
use Modules\UserTeam\Enums\Team\TeamTypeEnum;

class SettingsCommand extends AbstractCommand
{
    protected string $name = 'settings';

    protected string $description = 'Shows chat settings';

    protected bool $removeReplyMessage = true;

    public function run(): void
    {
        $this->typing();

        /** @var SettingsArtBotCommandHandlerContract $settingHandler */
        $settingHandler = $this->botService->commandHandler()->settings();

        try {
            $settingHandler->getSettings($this->team, $this->user);

            $message = new ListSettingsMessage();

            match ($this->team->data->type) {
                TeamTypeEnum::PRIVATE => $this->sendMessage($message),
                TeamTypeEnum::GROUP => function () use ($message): void {
                    $this->replyMessage(new SendSettingsToPrivateChatMessage());
                    $this->sendMessageToChat($this->getAuthor()->id, $message);
                },
            };
        } catch (ChatNotFound) {
            $this->sendMessage(new FatalErrorAlert());
        } catch (BotParticipantNotFound) {
            $this->removeReplyMessage = false;

            $this->replyMessage(new ArtBotParticipantNotInitializeAlert());
        }
    }
}
