<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Traits;

use Telegram\Bot\Actions;

trait ChatActions
{
    public function typing(): void
    {
        $this->replyWithChatAction(['action' => Actions::TYPING]);
    }

    public function upload_photo(): void
    {
        $this->replyWithChatAction(['action' => Actions::UPLOAD_PHOTO]);
    }

    public function record_video(): void
    {
        $this->replyWithChatAction(['action' => Actions::RECORD_VIDEO]);
    }

    public function upload_video(): void
    {
        $this->replyWithChatAction(['action' => Actions::UPLOAD_VIDEO]);
    }

    public function record_audio(): void
    {
        $this->replyWithChatAction(['action' => Actions::RECORD_AUDIO]);
    }

    public function upload_audio(): void
    {
        $this->replyWithChatAction(['action' => Actions::UPLOAD_AUDIO]);
    }

    public function record_voice(): void
    {
        $this->replyWithChatAction(['action' => Actions::RECORD_VOICE]);
    }

    public function upload_voice(): void
    {
        $this->replyWithChatAction(['action' => Actions::UPLOAD_VOICE]);
    }

    public function upload_document(): void
    {
        $this->replyWithChatAction(['action' => Actions::UPLOAD_DOCUMENT]);
    }

    public function choose_sticker(): void
    {
        $this->replyWithChatAction(['action' => Actions::CHOOSE_STICKER]);
    }

    public function find_location(): void
    {
        $this->replyWithChatAction(['action' => Actions::FIND_LOCATION]);
    }

    public function record_video_note(): void
    {
        $this->replyWithChatAction(['action' => Actions::RECORD_VIDEO_NOTE]);
    }

    public function upload_video_note(): void
    {
        $this->replyWithChatAction(['action' => Actions::UPLOAD_VIDEO_NOTE]);
    }
}
