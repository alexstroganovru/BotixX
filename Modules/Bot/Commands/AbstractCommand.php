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

        try {
            $this->initHandler();

            $this->run && $this->run();
        } catch (Throwable $e) {
            $this->defaultErrorHandle($e);
        }
    }

    private function getBotService(): BotContract
    {
        $token = $this->getTelegram()->getAccessToken();

        $botRepository = app()->make(BotRepositoryContract::class); // TODO: I'm not sure if this is normal :)
        $bot = $botRepository->findByToken($token);

        return BotManager::bot($bot);
    }

    private function initHandler(): self
    {
        try {
            $this->botCommandHandler = $this->getBotService()->commandHandler(data: $this->getUpdate());
        } catch (Throwable $e) {
            $this->handleError($e);
        }

        return $this;
    }

    private function log(): void
    {
        $chat = $this->getUpdate()->getChat();
        $message = $this->getUpdate()->getMessage();
        $user = $message->from;

        // $message->message_thread_id; // TODO: Add thread_id to reply message

        $this->replyMessage(ReplyMessageRequest::from(['text' => 'Type: '.$this->getUpdate()->objectType()]));
        $this->replyMessage(ReplyMessageRequest::from(['text' => 'Chat: '.json_encode($chat->toArray())]));
        $this->replyMessage(ReplyMessageRequest::from(['text' => 'Sender: '.json_encode($user->toArray())]));
        $this->replyMessage(ReplyMessageRequest::from(['text' => 'Message: '.json_encode($message->toArray())]));
    }

    private function handleError(Throwable $throwable): void
    {
        $this->run = false;

        match (class_basename($throwable)) {
            'TeamIsProcessing' => $this->replyMessage('Chat is processing'),
            'TeamSuspended' => $this->replyMessage('Chat is suspended'),
            'TeamStopped' => $this->replyMessage('Chat is stopped'),
            'TeamHasProblem' => $this->replyMessage('Chat has problem'),
            'TeamBlocked' => $this->replyMessage('Chat is blocked'),
            'TeamClosed' => $this->replyMessage('Chat is closed'),

            'TeamParticipantMuted' => $this->replyMessage('You can\'t write messages'),
            'TeamParticipantDemoted' => $this->replyMessage('You are demoted'),
            'TeamParticipantBanned' => $this->replyMessage('You are blocked'),

            default => $this->defaultErrorHandle($throwable)
        };
    }

    private function defaultErrorHandle(Throwable $throwable): void
    {
        report($throwable);
        $this->replyMessage('An unexpected error occurred. I\'m already learning how to fix it :)');
    }
}
