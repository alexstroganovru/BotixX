<?php

declare(strict_types=1);

namespace Modules\Services\ExtServices\AI\MidJourney\Repositories;

use Modules\Services\Contracts\Data\Service\CreateServiceWithSettingRequestContract;
use Modules\Services\Entities\Service;
use Modules\Services\Enums\Service\ServiceProviderEnum;
use Modules\Services\Exceptions\Model\ServiceNotFound;
use Modules\Services\ExtServices\AI\MidJourney\Data\CreateMidJourneyWithSettingRequest;
use Modules\Services\Repositories\ServiceRepository;

final readonly class MidJourneyRepository extends ServiceRepository
{
    public function existsByToken(int|string $token): bool
    {
        return Service::query()->where([
            'provider' => ServiceProviderEnum::MID_JOURNEY,
            'token' => $token,
        ])->exists();
    }

    public function findByToken(int|string $token): Service
    {
        return Service::query()->where([
            'provider' => ServiceProviderEnum::MID_JOURNEY,
            'token' => $token,
        ])->firstOr(static fn () => throw new ServiceNotFound());
    }

    public function createWithSetting(
        array|CreateMidJourneyWithSettingRequest|CreateServiceWithSettingRequestContract $request,
    ): Service {
        is_array($request) && $request = CreateMidJourneyWithSettingRequest::from($request);

        return parent::createWithSetting($request);
    }
}
