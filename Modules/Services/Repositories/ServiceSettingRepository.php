<?php

declare(strict_types=1);

namespace Modules\Services\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\Services\Contracts\Data\Service\CreateServiceSettingRequestContract;
use Modules\Services\Contracts\Repository\ServiceSettingRepositoryContract;
use Modules\Services\Data\Service\CreateServiceSettingRequest;
use Modules\Services\Entities\Service;
use Modules\Services\Entities\ServiceSetting;

final readonly class ServiceSettingRepository extends BaseRepository implements ServiceSettingRepositoryContract
{
    public function create(Service $service, array|CreateServiceSettingRequestContract $request): ServiceSetting
    {
        is_array($request) && $request = CreateServiceSettingRequest::from($request);

        return DB::transaction(static fn (): ServiceSetting => $service->setting()->create($request->toArray()));
    }
}
