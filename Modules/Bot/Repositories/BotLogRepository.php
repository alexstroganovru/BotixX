<?php

declare(strict_types=1);

namespace Modules\Bot\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\Bot\Contracts\Data\Entity\Bot\AddBotLogRequestContract;
use Modules\Bot\Contracts\Repository\BotLogRepositoryContract;
use Modules\Bot\Data\Model\Bot\AddBotLogRequest;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Entities\Bot\BotLog;
use Throwable;

final readonly class BotLogRepository extends BaseRepository implements BotLogRepositoryContract
{
    public function add(Bot $bot, array|AddBotLogRequestContract $request): ?BotLog
    {
        is_array($request) && $request = AddBotLogRequest::from($request);

        try {
            return DB::transaction(static fn (): BotLog => $bot->log()->create($request->toArray()));
        } catch (Throwable $e) {
            report($e);
            return null;
        }
    }
}
