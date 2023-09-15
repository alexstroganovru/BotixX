<?php

declare(strict_types=1);

namespace Modules\Bot\Actions\Traits;

use Illuminate\Validation\ValidationException;
use Modules\Bot\Contracts\Exception\ToTelegramException;
use Modules\Bot\Contracts\Message\MessageContract;
use Modules\Bot\Contracts\Repository\BotRepositoryContract;
use Modules\Bot\Contracts\Service\BotContract;
use Modules\Bot\Messages\Alert\FatalErrorAlert;
use Modules\Bot\Messages\Alert\MethodNotFoundAlert;
use Modules\Bot\Messages\Alert\ValidationErrorAlert;
use Modules\Bot\Messages\Base\Default\DefaultMessage;
use Modules\Bot\Services\BotManager;
use Modules\User\Entities\User\User;
use Modules\UserTeam\Entities\Team\Team;
use Telegram\Bot\Objects\Chat as TelegramChat;
use Telegram\Bot\Objects\Message as TelegramMessage;
use Telegram\Bot\Objects\User as TelegramAuthor;
use Throwable;

trait Action
{
    use ChatMessages;
    use HasAccess;
    use HasLanguage;

    protected BotContract $botService;

    protected Team $team;

    protected User $user;

    protected bool $removeReplyMessage = false;

    abstract public function getToken(): string;

    public function setTeam(Team $team): self
    {
        $this->team = $team;

        return $this;
    }

    public function setUser(User $user): self
    {
        $this->user = $user;

        return $this;
    }

    public function initialization(): void
    {
        $this->botService = $this->makeBotService();

        [$team, $user] = $this->botService->commandHandler()->init()->authorization($this->getUpdate());

        $this->setTeam($team)->setUser($user);

        method_exists($this, 'setLanguage') && $this->setLanguage(
            language: $this->team->data->language ?? $this->user->language ?? $this->bot->language ?? $this->language
        );

        method_exists($this, 'checkAccess') && $this->checkAccess();
    }

    protected function getMessage(): TelegramMessage
    {
        return $this->getUpdate()->getMessage();
    }

    protected function getAuthor(): TelegramAuthor
    {
        return $this->getMessage()->from;
    }

    protected function getChat(): TelegramChat
    {
        return $this->getMessage()->chat;
    }

    private function errorHandle(string|MessageContract|Throwable $throwable): void
    {
        is_string($throwable) && $throwable = new DefaultMessage(text: $throwable);

        $throwable instanceof ToTelegramException && $throwable = $throwable->getMessageToTelegram();

        if ($throwable instanceof MessageContract) {
            $throwable instanceof MethodNotFoundAlert && $this->removeReplyMessage = false;
            $this->sendMessage($throwable);
            return;
        }

        if ($throwable instanceof ValidationException) {
            $this->sendMessage((new ValidationErrorAlert())->setErrors($throwable->errors()));
            return;
        }

        $classMethodName = 'handle'.class_basename($throwable);
        if (method_exists(self::class, $classMethodName)) {
            $this->{$classMethodName}();
            return;
        }

        report($throwable);

        $this->sendMessage(new FatalErrorAlert());
    }

    private function makeBotService(): BotContract
    {
        $botRepository = app()->make(BotRepositoryContract::class); // TODO: I'm not sure if this is normal :)

        $botEntity = $botRepository->findByToken($this->getToken());

        return BotManager::bot($botEntity);
    }
}
