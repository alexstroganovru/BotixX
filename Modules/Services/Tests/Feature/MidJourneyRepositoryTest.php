<?php

use Modules\Services\Entities\Service;
use Modules\Services\Enums\ServiceProviderEnum;
use Modules\Services\ExtServices\AI\MidJourney\Repositories\MidJourneyRepository;

uses(Modules\Services\Tests\TestCase::class);

uses()->group('module-services', 'repositories', 'mid_journey');

beforeEach(function (): void {
    $this->serviceRepository = app()->make(MidJourneyRepository::class);
});

it('create new service:mid_journey [LONG]', function (): void {
    $serviceLongRequest = createServiceLongRequest(provider: ServiceProviderEnum::MID_JOURNEY);

    $serviceEntity = $this->serviceRepository->createLong($serviceLongRequest);

    expect($serviceEntity)->toBeInstanceOf(Service::class)
        ->token->toBe($serviceLongRequest->token, message: 'Token is not the same')
        ->provider->toBe($serviceLongRequest->provider, message: 'Provider is not the same');
});
