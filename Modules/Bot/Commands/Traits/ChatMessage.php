<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Traits;

use Modules\Services\ExtServices\Messages\Telegram\Contract\Data\DeleteMessageRequestContract;
use Modules\Services\ExtServices\Messages\Telegram\Contract\Data\MessageRequestContract;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\CopyMessageRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\ForwardMessageRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\SendAudioRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\SendDocumentRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\SendLocationRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\SendMediaGroupRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\SendMessageRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\SendPhotoRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\SendStickerRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\SendVideoRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\SendVoiceRequest;
use Telegram\Bot\Objects\Message as MessageObject;

trait ChatMessage
{
    public function sendMessage(SendMessageRequest $data): MessageObject
    {
        return $this->getTelegram()->sendMessage($data->toArray());
    }

    public function forwardMessage(ForwardMessageRequest $data): MessageObject
    {
        return $this->getTelegram()->forwardMessage($data->toArray());
    }

    public function copyMessage(CopyMessageRequest $data): MessageObject
    {
        return $this->getTelegram()->copyMessage($data->toArray());
    }

    public function sendPhoto(SendPhotoRequest $data): MessageObject
    {
        return $this->getTelegram()->sendPhoto($data->toArray());
    }

    public function sendAudio(SendAudioRequest $data): MessageObject
    {
        return $this->getTelegram()->sendAudio($data->toArray());
    }

    public function sendVideo(SendVideoRequest $data): MessageObject
    {
        return $this->getTelegram()->sendVideo($data->toArray());
    }

    public function sendDocument(SendDocumentRequest $data): MessageObject
    {
        return $this->getTelegram()->sendDocument($data->toArray());
    }

    public function sendVoice(SendVoiceRequest $data): MessageObject
    {
        return $this->getTelegram()->sendVoice($data->toArray());
    }

    public function sendSticker(SendStickerRequest $data): MessageObject
    {
        return $this->getTelegram()->sendSticker($data->toArray());
    }

    public function sendLocation(SendLocationRequest $data): MessageObject
    {
        return $this->getTelegram()->sendLocation($data->toArray());
    }

    public function sendMediaGroup(SendMediaGroupRequest $data): MessageObject
    {
        return $this->getTelegram()->sendMediaGroup($data->toArray());
    }

    public function sendInvoice(MessageRequestContract $data): MessageObject
    {
        // TODO: Implement sendInvoice() method for Telegram.
    }

    public function sendAnimation(MessageRequestContract $data): MessageObject
    {
        // TODO: Implement sendAnimation() method for Telegram.
    }

    public function sendVideoNote(MessageRequestContract $data): MessageObject
    {
        // TODO: Implement sendVideoNote() method for Telegram.
    }

    public function sendVenue(MessageRequestContract $data): MessageObject
    {
        // TODO: Implement sendVenue() method for Telegram.
    }

    public function sendContact(MessageRequestContract $data): MessageObject
    {
        // TODO: Implement sendContact() method for Telegram.
    }

    public function sendPoll(MessageRequestContract $data): MessageObject
    {
        // TODO: Implement sendPoll() method for Telegram.
    }

    public function sendDice(MessageRequestContract $data): MessageObject
    {
        // TODO: Implement sendDice() method for Telegram.
    }

    public function deleteMessage(DeleteMessageRequestContract $data): bool
    {
        return $this->getTelegram()->deleteMessage($data->toArray());
    }
}
