<?php

declare(strict_types=1);

namespace Modules\Bot\Dialogs;

use AlexStroganovRu\TelegramBotDialogs\Dialog;
use AlexStroganovRu\TelegramBotDialogs\Exceptions\UnexpectedUpdateType;
use Illuminate\Validation\ValidationException;
use Modules\Bot\Actions\Traits\Action;
use Modules\Bot\Contracts\Dialog\DialogContract;
use Telegram\Bot\Api as TelegramClient;
use Telegram\Bot\Objects\Update as TelegramCommandData;
use Throwable;

abstract class AbstractDialog extends Dialog implements DialogContract
{
    use Action;

    protected array $steps = ['run'];

    protected TelegramCommandData $update;

    public function __construct(int $chatId, TelegramClient $bot = null)
    {
        parent::__construct($chatId, $bot);

        reset($this->steps) !== 'run' &&
        $this->steps = ['run', ...$this->steps];
    }

    public function getUpdate(): TelegramCommandData
    {
        return $this->update;
    }

    public function getToken(): string
    {
        return $this->bot->getAccessToken();
    }

    abstract public function run(): void;

    protected function beforeEveryStep(TelegramCommandData $update, int $step): void
    {
        $this->update = $update;

        try {
            $this->initialization();
        } catch (Throwable $throwable) {
            $this->errorHandle($throwable);

            ! ($throwable instanceof ValidationException) && $this->end();

            throw new UnexpectedUpdateType();
        }
    }

    protected function afterEveryStep(TelegramCommandData $update, int $step): void
    {
        $this->removeReplyMessage && $this->deleteMessage();
    }
}
