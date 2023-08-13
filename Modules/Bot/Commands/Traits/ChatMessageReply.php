<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Traits;

use Modules\Services\ExtServices\Messages\Telegram\Data\Message\Reply\ReplyAudioRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\Reply\ReplyDocumentRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\Reply\ReplyLocationRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\Reply\ReplyMessageRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\Reply\ReplyPhotoRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\Reply\ReplyStickerRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\Reply\ReplyVideoRequest;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\Reply\ReplyVoiceRequest;
use Telegram\Bot\Objects\Message as MessageObject;

trait ChatMessageReply
{
    public function replyMessage(string|ReplyMessageRequest $data): MessageObject
    {
        $message = $this->getUpdate()->getMessage();

        is_string($data) && $data = ReplyMessageRequest::from([
            'text' => $data,
            'message_thread_id' => $message->message_thread_id ?? null,
        ]);

        return $this->replyWithMessage(array_merge($data->toArray(), ['reply_markup' => $data->reply_markup]));
    }

    public function replyPhoto(ReplyPhotoRequest $data): MessageObject
    {
        return $this->replyWithPhoto(array_merge($data->toArray(), ['reply_markup' => $data->reply_markup]));
    }

    public function replyAudio(ReplyAudioRequest $data): MessageObject
    {
        return $this->replyWithAudio(array_merge($data->toArray(), ['reply_markup' => $data->reply_markup]));
    }

    public function replyVideo(ReplyVideoRequest $data): MessageObject
    {
        return $this->replyWithAudio(array_merge($data->toArray(), ['reply_markup' => $data->reply_markup]));
    }

    public function replyVoice(ReplyVoiceRequest $data): MessageObject
    {
        return $this->replyWithVoice(array_merge($data->toArray(), ['reply_markup' => $data->reply_markup]));
    }

    public function replyDocument(ReplyDocumentRequest $data): MessageObject
    {
        return $this->replyWithDocument(array_merge($data->toArray(), ['reply_markup' => $data->reply_markup]));
    }

    public function replySticker(ReplyStickerRequest $data): MessageObject
    {
        return $this->replyWithSticker(array_merge($data->toArray(), ['reply_markup' => $data->reply_markup]));
    }

    public function replyLocation(ReplyLocationRequest $data): MessageObject
    {
        return $this->replyWithLocation(array_merge($data->toArray(), ['reply_markup' => $data->reply_markup]));
    }
}
