<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Traits;

use Telegram\Bot\Actions;

trait ChatActions
{
    public function typing(): self
    {
        $this->replyWithChatAction(['action' => Actions::TYPING]);

        return $this;
    }

    public function upload_photo(): self
    {
        $this->replyWithChatAction(['action' => Actions::UPLOAD_PHOTO]);

        return $this;
    }

    public function record_video(): self
    {
        $this->replyWithChatAction(['action' => Actions::RECORD_VIDEO]);

        return $this;
    }

    public function upload_video(): self
    {
        $this->replyWithChatAction(['action' => Actions::UPLOAD_VIDEO]);
        return $this;
    }

    public function record_audio(): self
    {
        $this->replyWithChatAction(['action' => Actions::RECORD_AUDIO]);

        return $this;
    }

    public function upload_audio(): self
    {
        $this->replyWithChatAction(['action' => Actions::UPLOAD_AUDIO]);

        return $this;
    }

    public function record_voice(): self
    {
        $this->replyWithChatAction(['action' => Actions::RECORD_VOICE]);

        return $this;
    }

    public function upload_voice(): self
    {
        $this->replyWithChatAction(['action' => Actions::UPLOAD_VOICE]);

        return $this;
    }

    public function upload_document(): self
    {
        $this->replyWithChatAction(['action' => Actions::UPLOAD_DOCUMENT]);

        return $this;
    }

    public function choose_sticker(): self
    {
        $this->replyWithChatAction(['action' => Actions::CHOOSE_STICKER]);

        return $this;
    }

    public function find_location(): self
    {
        $this->replyWithChatAction(['action' => Actions::FIND_LOCATION]);

        return $this;
    }

    public function record_video_note(): self
    {
        $this->replyWithChatAction(['action' => Actions::RECORD_VIDEO_NOTE]);

        return $this;
    }

    public function upload_video_note(): self
    {
        $this->replyWithChatAction(['action' => Actions::UPLOAD_VIDEO_NOTE]);

        return $this;
    }
}
