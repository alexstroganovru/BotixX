<?php

declare(strict_types=1);

namespace Modules\Bot\Http\Controllers;

use AlexStroganovRu\TelegramBotDialogs\Storages\Store as TelegramDialogsStore;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Bot\Contracts\Repository\BotRepositoryContract;
use Modules\Bot\Contracts\Service\Provider\Action\BotWebhookActionContract;
use Modules\Bot\Services\BotManager;
use Throwable;

final class BotWebhookController extends Controller
{
    public function __construct(
        private readonly BotRepositoryContract $repository,
        private readonly TelegramDialogsStore $store,
    ) {
    }

    public function webhook(string $token): string
    {
        try {
            $this->getBotWebhookByToken($token)
                ->setDialogStore($this->store)
                ->handle();

            return 'ok';
        } catch (Throwable $e) {
            report($e);
            abort(404);
        }
    }

    public function setWebhook(string $token): string
    {
        try {
            $this->getBotWebhookByToken($token)->set(url: url()->full());

            return 'ok';
        } catch (Throwable $e) {
            report($e);
            abort(404);
        }
    }

    public function infoWebhook(string $token): array
    {
        try {
            return $this->getBotWebhookByToken($token)->info()->toArray();
        } catch (Throwable $e) {
            report($e);
            abort(404);
        }
    }

    private function getBotWebhookByToken(string $token): BotWebhookActionContract
    {
        $bot = $this->repository->findByToken($token);

        return BotManager::bot($bot)->provider()->webhook();
    }
}
