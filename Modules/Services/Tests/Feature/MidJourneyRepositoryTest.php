<?php

use Modules\Services\Entities\Service;
use Modules\Services\Enums\Service\ServiceProviderEnum;
use Modules\Services\ExtServices\AI\MidJourney\Repositories\MidJourneyRepository;

uses(Modules\Services\Tests\TestCase::class);

uses()->group('module-services', 'repositories', 'mid_journey');

beforeEach(function (): void {
    $this->serviceEntity = createService(provider: ServiceProviderEnum::MID_JOURNEY);

    $this->serviceRepository = app()->make(MidJourneyRepository::class);
});

it('find service:midJourney byToken', function (): void {
    $serviceId = $this->serviceEntity->getKey();

    $serviceByToken = $this->serviceRepository->findByToken($this->serviceEntity->token);

    expect($serviceByToken->getKey())->toBe($serviceId, message: 'Service byToken is not found');
});

it('create new service:midJourney with data', function (): void {
    $serviceLongRequest = createServiceWithSettingRequest(provider: ServiceProviderEnum::MID_JOURNEY);

    $serviceEntity = $this->serviceRepository->createWithSetting($serviceLongRequest);

    expect($serviceEntity)->toBeInstanceOf(Service::class)
        ->token->toBe($serviceLongRequest->token, message: 'Token is not the same')
        ->provider->toBe($serviceLongRequest->provider, message: 'Provider is not the same');
});
