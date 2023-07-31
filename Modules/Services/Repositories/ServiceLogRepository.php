<?php

declare(strict_types=1);

namespace Modules\Services\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\Services\Contracts\Data\Service\AddServiceLogRequestContract;
use Modules\Services\Contracts\Repository\ServiceLogRepositoryContract;
use Modules\Services\Data\Service\AddServiceLogRequest;
use Modules\Services\Entities\Service;
use Modules\Services\Entities\ServiceLog;
use Throwable;

final readonly class ServiceLogRepository extends BaseRepository implements ServiceLogRepositoryContract
{
    public function add(Service $service, array|AddServiceLogRequestContract $request): ?ServiceLog
    {
        is_array($request) && $request = AddServiceLogRequest::from($request);

        try {
            return DB::transaction(static fn (): ServiceLog => $service->log()->create($request->toArray()));
        } catch (Throwable $e) {
            report($e);
            return null;
        }
    }
}
