<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Traits;

use Modules\Bot\Contracts\Message\MessageContract;
use Modules\Bot\Jobs\Bot\Messaging\DeleteMessageToBot;
use Modules\Bot\Jobs\Bot\Messaging\ForwardMessageToBot;
use Modules\Bot\Jobs\Bot\Messaging\ReplyMessageToBot;
use Modules\Bot\Jobs\Bot\Messaging\SendMessageToBot;
use Modules\Bot\Messages\Base\DefaultMessage;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\DeleteMessageRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\ForwardMessageRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\ReplyMessageRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\SendMessageRequest;

trait ChatMessages
{
    public function sendMessage(string|MessageContract $message): void
    {
        SendMessageToBot::dispatch(
            $this->botService->getBotEntity(),
            SendMessageRequest::from($this->getPrepareMessageData($message))
        );
    }

    public function replyMessage(string|MessageContract $message): void
    {
        ReplyMessageToBot::dispatch(
            $this->botService->getBotEntity(),
            ReplyMessageRequest::from(array_merge([
                'reply_to_message_id' => $this->getMessage()->messageId,
            ], $this->getPrepareMessageData($message)))
        );
    }

    public function forwardMessage(int $fromChatId): void
    {
        ForwardMessageToBot::dispatch(
            $this->botService->getBotEntity(),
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
            $this->botService->getBotEntity(),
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
