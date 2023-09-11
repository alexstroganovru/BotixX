<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Provider\Telegram\Action;

use Modules\Bot\Contracts\Data\Job\Bot\Messaging\CopyMessageRequestContract;
use Modules\Bot\Contracts\Data\Job\Bot\Messaging\DeleteMessageRequestContract;
use Modules\Bot\Contracts\Data\Job\Bot\Messaging\ForwardMessageRequestContract;
use Modules\Bot\Contracts\Data\Job\Bot\Messaging\MessageRequestContract;
use Modules\Bot\Contracts\Data\Job\Bot\Messaging\ReplyMessageRequestContract;
use Modules\Bot\Contracts\Data\Job\Bot\Messaging\SendMessageRequestContract;
use Modules\Bot\Contracts\Service\Provider\Action\BotMessagingActionContract;
use Modules\Bot\Services\Provider\Telegram\Traits\TelegramAction;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\SendAudioRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\SendDocumentRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\SendLocationRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\SendMediaGroupRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\SendPhotoRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\SendStickerRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\SendVideoRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\SendVoiceRequest;
use Telegram\Bot\Actions;
use Telegram\Bot\Objects\Message as TelegramMessage;

final readonly class TelegramMessagingAction implements BotMessagingActionContract
{
    use TelegramAction;

    public function actionSendMessage(int|string $chat_id): void
    {
        $this->client->sendChatAction([
            'chat_id' => $chat_id,
            'action' => Actions::TYPING,
        ]);
    }

    public function sendMessage(SendMessageRequestContract $request): TelegramMessage
    {
        return $this->client->sendMessage($this->prepareRequest($request));
    }

    public function replyMessage(ReplyMessageRequestContract $request): TelegramMessage
    {
        return $this->client->sendMessage($request->toArray());
    }

    public function forwardMessage(ForwardMessageRequestContract $request): TelegramMessage
    {
        return $this->client->forwardMessage($request->toArray());
    }

    public function copyMessage(CopyMessageRequestContract $request): TelegramMessage
    {
        return $this->client->copyMessage($request->toArray());
    }

    public function deleteMessage(DeleteMessageRequestContract $request): bool
    {
        return $this->client->deleteMessage($request->toArray());
    }

    // ---

    public function sendPhoto(SendPhotoRequest $request): TelegramMessage
    {
        return $this->client->sendPhoto($request->toArray());
    }

    public function sendAudio(SendAudioRequest $request): TelegramMessage
    {
        return $this->client->sendAudio($request->toArray());
    }

    public function sendVideo(SendVideoRequest $request): TelegramMessage
    {
        return $this->client->sendVideo($request->toArray());
    }

    public function sendDocument(SendDocumentRequest $request): TelegramMessage
    {
        return $this->client->sendDocument($request->toArray());
    }

    public function sendVoice(SendVoiceRequest $request): TelegramMessage
    {
        return $this->client->sendVoice($request->toArray());
    }

    public function sendSticker(SendStickerRequest $request): TelegramMessage
    {
        return $this->client->sendSticker($request->toArray());
    }

    public function sendLocation(SendLocationRequest $request): TelegramMessage
    {
        return $this->client->sendLocation($request->toArray());
    }

    public function sendMediaGroup(SendMediaGroupRequest $request): TelegramMessage
    {
        return $this->client->sendMediaGroup($request->toArray());
    }

    public function sendInvoice(MessageRequestContract $request): TelegramMessage
    {
        // TODO: Implement sendInvoice() method for Telegram.
    }

    public function sendAnimation(MessageRequestContract $request): TelegramMessage
    {
        // TODO: Implement sendAnimation() method for Telegram.
    }

    public function sendVideoNote(MessageRequestContract $request): TelegramMessage
    {
        // TODO: Implement sendVideoNote() method for Telegram.
    }

    public function sendVenue(MessageRequestContract $request): TelegramMessage
    {
        // TODO: Implement sendVenue() method for Telegram.
    }

    public function sendContact(MessageRequestContract $request): TelegramMessage
    {
        // TODO: Implement sendContact() method for Telegram.
    }

    public function sendPoll(MessageRequestContract $request): TelegramMessage
    {
        // TODO: Implement sendPoll() method for Telegram.
    }

    public function sendDice(MessageRequestContract $request): TelegramMessage
    {
        // TODO: Implement sendDice() method for Telegram.
    }

    private function prepareRequest(MessageRequestContract $request): array
    {
        return array_filter([
            ...$request->toArray(),
            'reply_markup' => $request->reply_markup,
        ]);
    }
}
