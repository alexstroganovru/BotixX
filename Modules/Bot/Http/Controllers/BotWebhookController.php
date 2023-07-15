<?php

declare(strict_types=1);

namespace Modules\Bot\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Bot\Contracts\BotWebhookContract;
use Modules\Bot\Contracts\Repository\BotRepositoryContract;
use Modules\Bot\Services\BotHub;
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
            $this->getBotByToken($token)->handle();

            return 'ok';
        } catch (Throwable $e) {
            report($e);
            abort(404);
        }
    }

    public function setWebhook(string $token): string
    {
        try {
            $this->getBotByToken($token)->set(url: url()->full());

            return 'ok';
        } catch (Throwable $e) {
            report($e);
            abort(404);
        }
    }

    private function getBotByToken(string $token): BotWebhookContract
    {
        $bot = $this->repository->findByToken($token);

        return BotHub::bot($bot)->webhook();
    }
}
