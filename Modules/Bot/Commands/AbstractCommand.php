<?php

declare(strict_types=1);

namespace Modules\Bot\Commands;

use Modules\Bot\Commands\Traits\ChatActions;
use Modules\Bot\Commands\Traits\ChatMessage;
use Modules\Bot\Commands\Traits\ChatMessageReply;
use Modules\Bot\Commands\Traits\Keyboard;
use Modules\Bot\Contracts\Command\CommandContract;
use Modules\Bot\Contracts\Repository\BotRepositoryContract;
use Modules\Bot\Contracts\Service\BotCommandHandlerContract;
use Modules\Bot\Contracts\Service\BotContract;
use Modules\Bot\Services\BotManager;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\Reply\ReplyMessageRequest;
use Telegram\Bot\Commands\Command;
use Throwable;

abstract class AbstractCommand extends Command implements CommandContract
{
    use ChatActions;
    use ChatMessage;
    use ChatMessageReply;
    use Keyboard;

    private BotContract $botService;

    private BotCommandHandlerContract $botCommandHandler;

    private bool $run = true;

    public function handle(): void
    {
        $this->log();

        $this->init();

        try {
            $this->run && $this->run();
        } catch (Throwable $e) {
            $this->defaultError($e);
        }
    }

    private function getBotService(): BotContract
    {
        $token = $this->getTelegram()->getAccessToken();

        $botRepository = app()->make(BotRepositoryContract::class); // TODO: I'm not sure if this is normal :)
        $bot = $botRepository->findByToken($token);

        return BotManager::bot($bot);
    }

    private function init(): self
    {
        try {
            $this->botCommandHandler = $this->getBotService()->commandHandler(data: $this->getUpdate());
        } catch (Throwable $e) {
            $this->handleInitError($e);
            $this->run = false;
        }

        return $this;
    }

    private function handleInitError(Throwable $throwable): void
    {
        $this->run = false;

        match (class_basename($throwable)) {
            'UserIsNew' => $this->replyMessage('User is new'),

            'UserIsProcessing' => $this->replyMessage('User is processing'),
            'UserSuspended' => $this->replyMessage('User is suspended'),
            'UserStopped' => $this->replyMessage('User is stopped'),
            'UserHasProblem' => $this->replyMessage('User has problem'),
            'UserBlocked' => $this->replyMessage('User is blocked'),
            'UserClosed' => $this->replyMessage('User is closed'),

            'TeamIsNew' => $this->replyMessage('Chat is new'),
            'TeamIsProcessing' => $this->replyMessage('Chat is processing'),
            'TeamSuspended' => $this->replyMessage('Chat is suspended'),
            'TeamStopped' => $this->replyMessage('Chat is stopped'),
            'TeamHasProblem' => $this->replyMessage('Chat has problem'),
            'TeamBlocked' => $this->replyMessage('Chat is blocked'),
            'TeamClosed' => $this->replyMessage('Chat is closed'),

            'TeamParticipantMuted' => $this->replyMessage('You can\'t write messages'),
            'TeamParticipantDemoted' => $this->replyMessage('You are demoted'),
            'TeamParticipantBanned' => $this->replyMessage('You are blocked'),

            default => $this->defaultError($throwable)
        };
    }

    private function defaultError(Throwable $throwable): void
    {
        report($throwable);
        $this->replyMessage('An unexpected error occurred. I\'m already learning how to fix it :)');
    }

    private function log(): void
    {
        $message = $this->getUpdate()->getMessage();

        $this->replyMessage(ReplyMessageRequest::from([
            'reply_to_message_id' => $message->messageId,
            'message_thread_id' => $message->message_thread_id ?? null,
            'text' => 'Sender: '.json_encode($message->from->toArray()),
        ]));
    }
}
