<?php

declare(strict_types=1);

namespace Modules\Bot\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\Bot\Contracts\Data\Entity\Bot\CreateBotDataRequestContract;
use Modules\Bot\Contracts\Repository\BotDataRepositoryContract;
use Modules\Bot\Data\Model\Bot\CreateBotDataRequest;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Entities\Bot\BotData;
use Modules\Bot\Exceptions\Model\Bot\BotDataNotCreated;
use Throwable;

readonly class BotDataRepository extends BaseRepository implements BotDataRepositoryContract
{
    public function create(Bot $bot, array|CreateBotDataRequestContract $request): BotData
    {
        is_array($request) && $request = CreateBotDataRequest::from($request);

        try {
            return DB::transaction(static fn (): BotData => $bot->data()->create($request->toArray()));
        } catch (Throwable $e) {
            report($e);
            throw new BotDataNotCreated();
        }
    }
}
