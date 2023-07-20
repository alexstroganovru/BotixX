<?php

declare(strict_types=1);

namespace Modules\Services\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\Services\Contracts\Data\CreateServiceDataRequestContract;
use Modules\Services\Contracts\Repository\ServiceDataRepositoryContract;
use Modules\Services\Data\Service\CreateServiceDataRequest;
use Modules\Services\Entities\Service;
use Modules\Services\Entities\ServiceData;

final readonly class ServiceDataRepository extends BaseRepository implements ServiceDataRepositoryContract
{
    public function create(Service $service, array|CreateServiceDataRequestContract $data): ServiceData
    {
        is_array($data) && $data = CreateServiceDataRequest::from($data);

        return DB::transaction(static fn (): ServiceData => $service->data()->create($data->toArray()));
    }
}
