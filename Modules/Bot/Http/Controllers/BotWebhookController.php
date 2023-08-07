<?php

declare(strict_types=1);

namespace Modules\Bot\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Bot\Contracts\Repository\BotRepositoryContract;
use Modules\Bot\Contracts\Service\BotWebhookContract;
use Modules\Bot\Services\BotManager;
use Throwable;

final class BotWebhookController extends Controller
{
    public function __construct(
        private readonly BotRepositoryContract $repository,
    ) {
    }

    public function webhook(string $token): string
    {
        try {
            $this->getBotWebhookByToken($token)->handle();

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

    private function getBotWebhookByToken(string $token): BotWebhookContract
    {
        $bot = $this->repository->findByToken($token);

        return BotManager::bot($bot)->webhook();
    }
}
