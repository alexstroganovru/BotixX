<?php

declare(strict_types=1);

namespace Modules\Bot\Commands;

use App\Data\BaseData;
use Illuminate\Validation\ValidationException;
use Modules\Bot\Commands\Traits\ChatActions;
use Modules\Bot\Commands\Traits\ChatMessages;
use Modules\Bot\Commands\Traits\Dialog;
use Modules\Bot\Commands\Traits\HasAccess;
use Modules\Bot\Commands\Traits\HasLanguage;
use Modules\Bot\Contracts\Command\CommandContract;
use Modules\Bot\Contracts\Command\CommandForChannel;
use Modules\Bot\Contracts\Command\CommandForGroup;
use Modules\Bot\Contracts\Command\CommandForPrivate;
use Modules\Bot\Contracts\Exception\ToTelegramException;
use Modules\Bot\Contracts\Message\MessageContract;
use Modules\Bot\Contracts\Repository\BotRepositoryContract;
use Modules\Bot\Contracts\Service\BotContract;
use Modules\Bot\Messages\Alert\FatalErrorAlert;
use Modules\Bot\Messages\Alert\MethodNotFoundAlert;
use Modules\Bot\Messages\Alert\ValidationErrorAlert;
use Modules\Bot\Messages\Base\DefaultMessage;
use Modules\Bot\Services\BotManager;
use Modules\User\Entities\User\User;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\TeamTypeEnum;
use Telegram\Bot\Commands\Command;
use Telegram\Bot\Objects\Chat as TelegramChat;
use Telegram\Bot\Objects\Message as TelegramMessage;
use Telegram\Bot\Objects\User as TelegramUser;
use Throwable;

abstract class AbstractCommand extends Command implements CommandContract
{
    use ChatActions;
    use ChatMessages;
    use Dialog;
    use HasAccess;
    use HasLanguage;

    protected BotContract $botService;

    protected User $user;

    protected Team $team;

    protected bool $removeReplyMessage = false;

    public function handle(): void
    {
        try {
            $this->beforeHandle();

            $this->runHandle();

            $this->afterHandle();
        } catch (Throwable $e) {
            $this->errorHandle($e);
        }
    }

    public function run(): void
    {
    }

    public function beforeHandle(): void
    {
        $this->botService = $this->makeBotService();

        [$this->team, $this->user] = $this->botService->commandHandler()->init()->authorization($this->getUpdate());

        $language = $this->team->data->language ?? $this->user->language ?? $this->bot->language ?? null;

        method_exists($this, 'setLanguage') && $language && $this->setLanguage($language);

        method_exists($this, 'checkAccess') && $this->checkAccess();
    }

    public function runHandle(): void
    {
        $type = $this->team->data->type;

        if ($this instanceof CommandForPrivate && $type === TeamTypeEnum::PRIVATE) {
            $this->runToPrivate();
            return;
        }

        if ($this instanceof CommandForChannel && $type === TeamTypeEnum::CHANNEL) {
            $this->runToChannel();
            return;
        }

        $types = [TeamTypeEnum::GROUP, TeamTypeEnum::CHANNEL];
        if ($this instanceof CommandForGroup && in_array($type, $types, true)) {
            $this->runToGroup();
            return;
        }

        method_exists($this, 'runDialog') &&
        $this->hasDialog() ? $this->runDialog() : $this->run();
    }

    public function afterHandle(): void
    {
        $this->removeReplyMessage && $this->deleteMessage();
    }

    public function errorHandle(string|MessageContract|Throwable $throwable): void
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

    protected function getMessage(): TelegramMessage
    {
        return $this->getUpdate()->getMessage();
    }

    protected function getUser(): TelegramUser
    {
        return $this->getMessage()->from;
    }

    protected function getChat(): TelegramChat
    {
        return $this->getMessage()->chat;
    }

    private function makeBotService(): BotContract
    {
        $token = $this->getTelegram()->getAccessToken();

        $botRepository = app()->make(BotRepositoryContract::class); // TODO: I'm not sure if this is normal :)

        $botEntity = $botRepository->findByToken($token);

        return BotManager::bot($botEntity);
    }
}
