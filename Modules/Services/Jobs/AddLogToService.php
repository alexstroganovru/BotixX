<?php

namespace Modules\Services\Jobs;

use App\Jobs\AbstractJob;
use Modules\Services\Contracts\Repository\ServiceRepositoryContract;
use Modules\Services\Data\Service\AddServiceLogRequest;
use Modules\Services\Entities\Service;
use Modules\Services\Enums\Service\ServiceLogTypeEnum;

final class AddLogToService extends AbstractJob
{
    public function __construct(
        public readonly Service $service,
        public readonly array $data,
        public readonly ?ServiceLogTypeEnum $type = ServiceLogTypeEnum::DEFAULT,
    ) {
    }

    public function handle(ServiceRepositoryContract $repository): void
    {
        $repository->addLog(
            $this->service,
            AddServiceLogRequest::from([
                'type' => $this->type,
                'data' => $this->data,
            ])
        );
    }
}
