<?php

declare(strict_types=1);

namespace Modules\Bot\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Bot\Contracts\BotRepositoryContract;
use Modules\Bot\Services\BotHub;

class BotWebhookController extends Controller
{
    public function __invoke(
        BotRepositoryContract $repository,
        string $token
    ): string {
        $bot = $repository->getByToken($token);

        BotHub::bot($bot)->webhook();

        return 'ok';
    }
}
