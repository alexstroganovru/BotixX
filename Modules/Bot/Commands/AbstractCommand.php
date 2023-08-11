<?php

declare(strict_types=1);

namespace Modules\Bot\Commands;

use Modules\Bot\Commands\Traits\ChatActions;
use Modules\Bot\Commands\Traits\ChatMessageReply;
use Modules\Bot\Commands\Traits\HandleErrors;
use Modules\Bot\Commands\Traits\Keyboard;
use Modules\Bot\Contracts\Command\CommandContract;
use Modules\Bot\Contracts\Repository\BotRepositoryContract;
use Modules\Bot\Contracts\Service\BotCommandHandlerContract;
use Modules\Bot\Contracts\Service\BotContract;
use Modules\Bot\Jobs\Bot\Messaging\DeleteMessageToBot;
use Modules\Bot\Services\BotManager;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\DeleteMessageRequest;
use Telegram\Bot\Commands\Command;
use Telegram\Bot\Objects\Message as TelegramMessage;
use Throwable;

abstract class AbstractCommand extends Command implements CommandContract
{
    use ChatActions;
    use ChatMessageReply;
    use HandleErrors;
    use Keyboard;

    protected bool $removeReplyMessage = false;

    private bool $run = true;

    private BotContract $botService;

    private BotCommandHandlerContract $botCommandHandler;

    public function handle(): void
    {
        $this->beforeHandle();

        try {
            $this->run && $this->run();
        } catch (Throwable $e) {
            $this->defaultError($e);
        }

        $this->afterHandle();
    }

    public function beforeHandle(): void
    {
        $this->botService = $this->makeBotService();

        try {
            $this->botCommandHandler = $this->botService->commandHandler(data: $this->getUpdate());
        } catch (Throwable $e) {
            $this->handleInitError($e);
        }
    }

    public function afterHandle(): void
    {
        $this->removeReplyMessage && $this->removeReplyMessage();
    }

    private function removeReplyMessage(): void
    {
        /** @var TelegramMessage $message */
        $message = $this->getUpdate()->getMessage();

        DeleteMessageToBot::dispatch(
            $this->botService->getBotEntity(),
            DeleteMessageRequest::from([
                'chat_id' => $message->chat->id,
                'message_id' => $message->messageId,
            ])
        );
    }

    private function makeBotService(): BotContract
    {
        $token = $this->getTelegram()->getAccessToken();

        $botRepository = app()->make(BotRepositoryContract::class); // TODO: I'm not sure if this is normal :)

        $botEntity = $botRepository->findByToken($token);

        return BotManager::bot($botEntity);
    }
}
