<?php

declare(strict_types=1);

namespace Modules\Bot\Actions\Traits;

use Modules\Bot\Contracts\Message\MessageContract;
use Modules\Bot\Jobs\Messaging\DeleteMessageToBot;
use Modules\Bot\Jobs\Messaging\ForwardMessageToBot;
use Modules\Bot\Jobs\Messaging\ReplyMessageToBot;
use Modules\Bot\Jobs\Messaging\SendMessageToBot;
use Modules\Bot\Messages\Base\Default\DefaultMessage;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\DeleteMessageRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\ForwardMessageRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\ReplyMessageRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\SendMessageRequest;

trait ChatMessages
{
    public function typing(): self
    {
        $this->botService->commandHandler()->provider()->messaging()
            ->actionSendMessage($this->getChat()->id);

        return $this;
    }

    public function sendMessage(string|MessageContract $message): void
    {
        SendMessageToBot::dispatch(
            $this->botService->getBot(),
            SendMessageRequest::from($this->getPrepareMessageData($message))
        );
    }

    public function sendMessageToChat(int $chatId, string|MessageContract $message): void
    {
        SendMessageToBot::dispatch(
            $this->botService->getBot(),
            SendMessageRequest::from([
                'chat_id' => $chatId,
                ...$message->toArray(),
            ])
        );
    }

    public function replyMessage(string|MessageContract $message): void
    {
        ReplyMessageToBot::dispatch(
            $this->botService->getBot(),
            ReplyMessageRequest::from(array_merge([
                'reply_to_message_id' => $this->getMessage()->messageId,
            ], $this->getPrepareMessageData($message)))
        );
    }

    public function forwardMessage(int $fromChatId): void
    {
        ForwardMessageToBot::dispatch(
            $this->botService->getBot(),
            ForwardMessageRequest::from([
                'chat_id' => $this->getChat()->id,
                'from_chat_id' => $fromChatId,
                'message_id' => $this->getMessage()->messageId,
            ])
        );
    }

    public function deleteMessage(int $messageId = null): void
    {
        DeleteMessageToBot::dispatch(
            $this->botService->getBot(),
            DeleteMessageRequest::from([
                'chat_id' => $this->getChat()->id,
                'message_id' => $messageId ?: $this->getMessage()->messageId,
            ])
        );
    }

    private function getPrepareMessageData(string|MessageContract $message): array
    {
        is_string($message) && $message = new DefaultMessage(text: $message);

        return [
            'chat_id' => $this->getChat()->id,
            'message_thread_id' => $this->getMessage()->message_thread_id,
            ...$message->toArray(),
        ];
    }
}
