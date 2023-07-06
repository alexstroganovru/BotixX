<?php

declare(strict_types=1);

namespace Modules\Bot\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Bot\Contracts\BotRepositoryContract;
use Modules\Bot\Contracts\BotServiceContract;

class BotWebhookController extends Controller
{
    public function __invoke(
        BotServiceContract $service,
        BotRepositoryContract $repository,
        string $token
    ): string {
        $bot = $repository->getByToken($token);

        $service->setBot($bot)->factory()->webhook();

        return 'ok';
    }
}
